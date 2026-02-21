<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");
class Admin_logins extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();

		$this->load->library('PHPMailer_Lib');
		$this->load->model('mainmodel');
	}


	public function index()
	{
		if ($this->session->userdata('superid')) {
			redirect(admin_url('dashboard'));
		}
		if ($this->input->post()) {
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('password', 'Password', 'required');
			if ($this->form_validation->run() == FALSE) {
				$err = $this->form_validation->error_array();
				$this->session->set_flashdata('form_err', $err);
				redirect(current_url());
			} else {
				$email = $this->input->post('email');
				$pass = $this->input->post('password');
				$det = $this->Mainmodel->gettablerow('tbl_superadmin', array('email' => $email));
				if (!empty($det)) {
					$this->load->library('encryption');
			        $de_password=$this->encryption->decrypt($det->password);
					//$de_password = $det->password;
					if ($de_password == $pass) {
						$this->session->set_userdata('superid', $det->id);
						redirect(ADMIN_URL . '/dashboard');
					} else {
						$this->session->set_flashdata('err', 'Password wrong!');
					}
				} else {
					$this->session->set_flashdata('err', 'Your email id not registered!');
				}
			}
		}
		$this->load->view('superadmin/signin');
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

	public function changepasswordd()
	{
		$this->load->view('superadmin/changepasswordd');
	}

	public function update_password()
{
    $this->load->library('encryption');
    $this->load->model('Mainmodel'); // If not autoloaded

    $oldpass = $this->input->post('oldpass');
    $newpass = $this->input->post('newpass');
    $confirmpass = $this->input->post('confirmpass');

    $admin_id = 1; // Or whatever your actual admin ID is
// or use 1 if static

    // Fetch current password from DB
    $admin = $this->Mainmodel->get_single_data('tbl_superadmin', array('id' => $admin_id));

    if (!$admin) {
        $this->session->set_flashdata('err', 'Admin user not found.');
        redirect('admin/changepasswordd');
    }

    $current_password = $this->encryption->decrypt($admin->password);

    if ($current_password !== $oldpass) {
        $this->session->set_flashdata('err', 'Current password is incorrect.');
        redirect('admin/changepasswordd');
    }

    if ($newpass !== $confirmpass) {
        $this->session->set_flashdata('err', 'New password and confirm password do not match.');
        redirect('superadmin/changepasswordd');
    }

    // Encrypt new password and update
    $new_encrypted = $this->encryption->encrypt($newpass);
    $this->Mainmodel->updatedata('tbl_superadmin', array('id' => $admin_id), array('password' => $new_encrypted));

    $this->session->set_flashdata('msg', 'Password changed successfully.');
    redirect('admin/changepasswordd');
}


	public function password()
	{
		$this->load->library('encryption');
		$en = $this->encryption->encrypt('Snginfo@638255');
		$this->Mainmodel->updatedata('tbl_superadmin', array('id' => 1), array('password' => $en));

		echo $en;
	}

	public function dashboard()
	{
		if (!$this->session->userdata('superid')) {
			redirect(base_url());
		}
		
		$data['rera']= $this->Mainmodel->dashboard_counter('tbl_dashboard_counter','rera_count');
		if (empty($data['rera']->count)) {
			$data['rera'] = $this->Mainmodel->dashboard_count_total('tbl_rera', "");
		} 

		$data['tncp']= $this->Mainmodel->dashboard_counter('tbl_dashboard_counter','tncp_count');
		if (empty($data['tncp']->count)) {
			$data['tncp'] = $this->Mainmodel->dashboard_count_total('tbl_tncp', "");
		} 

		$data['auction']= $this->Mainmodel->dashboard_counter('tbl_dashboard_counter','auction_count');
		if (empty($data['auction']->count)) {
			$data['auction'] = $this->Mainmodel->dashboard_count('tbl_auction_notice', "");
		} 

		$data['public_notice']= $this->Mainmodel->dashboard_counter('tbl_dashboard_counter','courtcase_count');
		if (empty($data['public_notice']->count)) {
			$data['public_notice'] = $this->Mainmodel->dashboard_count('tbl_public_notice', "");
		} 

		$data['courtcase']= $this->Mainmodel->dashboard_counter('tbl_dashboard_counter','publicnotice_count');
		if (empty($data['courtcase']->count)) {
			$data['courtcase'] = $this->Mainmodel->dashboard_count('tbl_property_courtcase', "");
		} 

       $data['total_count'] = $data['rera']->count + $data['tncp']->count + $data['auction']->count + $data['public_notice']->count + $data['courtcase']->count;
		
	$this->load->view('superadmin/dashboard',$data);
	}

	public function deleteTableRowDataAjax()
    {
        $record_id = $this->input->post('record_id');
        $table = $this->input->post('table');
        $pid = $this->input->post('pid');
        $status = $this->input->post('status');

		echo json_encode($table);


        // $res = $this->Mainmodel->deleteTableRowDataAjax($table, $pid, $record_id);
        // if($res>0)
        // {   
        //     $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible" role="alert" style="border-radius: 4px;background: #50ad6c;font-size: 14px;text-align: center;color: #fff;"><i class="fa fa-check" aria-hidden="true"></i> '.$status.' Deleted Successfully!<button title="close" type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button></div>'); 
        //     echo json_encode(1);
            
        // }else{
        //     $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible" role="alert" style="border-radius: 4px;font-size: 16px;text-align: center;color: #fff;"><i class="fa fa-cloud-upload" aria-hidden="true"></i> Opps! Something went wrong. Please try again.<button title="close" type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button></div>');
        //     echo json_encode(0);
        // }
        
    }

	public function webinfo()
	{
		if ($this->input->post()) {
			$data = array(
				"email" => $this->input->post('email', TRUE),
				"contact" => $this->input->post('contact', TRUE),
				"whatsapp_number" => $this->input->post('whatsapp_number', TRUE),
				"addr" => $this->input->post('addr', TRUE),
				"facebook" => $this->input->post('facebook', TRUE),
				"linkedin" => $this->input->post('linkedin', TRUE),
				"twitter" => $this->input->post('twitter', TRUE),
				"youtube" => $this->input->post('youtube', TRUE),
				"whatsapp" => $this->input->post('whatsapp', TRUE),
				"pinterest" => $this->input->post('pinterest', TRUE),
				"instagram" => $this->input->post('instagram', TRUE),
				"view_document_amount" => $this->input->post('view_document_amount', TRUE)
			);

			if (!empty($_FILES['logo']['name'])) {
				$img = $this->fileuplod('logo', array('upload_path' => './allimgs/home_images/banner/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));
				$data['logo'] = $img;
				// $filnename = $_FILES['logo']['tmp_name'];
				// $slug = rand();
				// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
				// $data['logo']  = $resss['public_id'];
				// $dd=$this->input->post('oldimg');
				// if(!empty($dd))
				// {
				// 	$og=$this->input->post('oldimg');
				// 	\Cloudinary\Uploader::destroy($og);
				// }

			}
			$rw = $this->Mainmodel->updatedata('tbl_webconfig', array("id" => "1"), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . '/webinfo');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . '/webinfo');
			}
		} else {
			$data['getrow'] = $this->Mainmodel->gettablerow('tbl_webconfig', array("id" => "1"));
			$this->load->view('superadmin/webinfo', $data);
		}
	}

	public function bank()
	{

		if ($this->input->post()) {
			$data = array(
				"bank_name" => $this->input->post('name', TRUE),
			);

			$rw = $this->Mainmodel->adddata('tbl_bank', $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . '/bank');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . '/bank');
			}
		}
		$data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status!=' => 1));
		$this->load->view('superadmin/bank', $data);
	}

	public function bank_edit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"bank_name" => $this->input->post('name', TRUE),
			);

			$rw = $this->Mainmodel->updatedata('tbl_bank', array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . '/bank');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . '/bank');
			}
		}
		$data['bank'] = $this->Mainmodel->gettablerow("tbl_bank", array('id' => $id));
		$this->load->view('superadmin/bank_edit', $data);
	}

	public function deletebank()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		$rd = $this->Mainmodel->gettablerow("tbl_bank", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_bank", "id", $id);
		if ($result) {

			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'bank');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'bank');
		}
	}
	public function profile()
	{
		if ($this->input->post()) {
			$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
			// Validation For Name Field
			$this->form_validation->set_rules('name', 'Name', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			if ($this->form_validation->run() == false) {
				$data['getrow'] = $this->Mainmodel->getrow("tbl_superadmin", array("id" => $this->session->userdata('superid')));
				$this->load->view('superadmin/profile', $data);
			} else {
				$data = array(
					"name" => $this->input->post('name', true),
					"email" => $this->input->post('email', true),
					"surname" => $this->input->post('surname', true),
					"mobile" => $this->input->post('mobile', true),
					"server_port" => $this->input->post('server_port', true),
					"server_username" => $this->input->post('server_username', true),
					"server_password" => $this->input->post('server_password', true),
					"server_smtp" => $this->input->post('server_smtp', true)
				);
				if (!empty($_FILES['file']['tmp_name'])) {
					$filnename = $_FILES['file']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload(
						$filnename,
						array(
							'public_id' => $slug,
							"folder" => "allimgs/"
						)
					);
					$data['profilepic'] = $resss['public_id'];
					if ($this->input->post('old-img')) {
						\Cloudinary\Uploader::destroy($this->input->post('old-img'));
					}
				}
				$rw = $this->Mainmodel->updatedata("tbl_superadmin", array("id" => $this->session->userdata('superid')), $data);
				if ($rw) {
					$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
					redirect(admin_url() . '/profile');
				} else {
					$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
					redirect(admin_url() . 'superadmin/profile');
				}
			}
		} else {
			$data['getrow'] = $this->Mainmodel->gettablerow("tbl_superadmin", array("id" => $this->session->userdata('superid')));
			$this->load->view('superadmin/profile', $data);
		}
	}

	public function logout()
	{
		if ($this->session->userdata('superid')) {
			$this->session->unset_userdata('superid');
			redirect(base_url());
		}
	}
	public function legal_formats()
	{
		if ($this->input->post()) {
			$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
			// Validation For Name Field
			$this->form_validation->set_rules('title', 'Title', 'required');
			$this->form_validation->set_rules('desp', 'Description', 'required');
			if ($this->form_validation->run() == true) {
				$data = array(
					'title' => $this->input->post('title'),
					'desp' => $this->input->post('desp'),
					'bar' => json_encode($this->input->post('bar'))
				);
				if (!empty($_FILES['file']['tmp_name'])) {

					$filnename = $_FILES['file']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload(
						$filnename,
						array(
							'public_id' => $slug,
							"folder" => "allimgs/"
						)
					);
					$data['usbimg'] = $resss['public_id'];
					if ($this->input->post('usbimg')) {
						\Cloudinary\Uploader::destroy($this->input->post('usbimg'));
					}
				}

				$indata = $this->Mainmodel->adddata('tbl_legal_category', $data);
				if ($indata) {
					$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Inserted successfully !!</p>');
					redirect(admin_url() . '/legal_formats');
				} else {
					$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Something Went Wrong !!</p>');
					redirect(admin_url() . '/legal_formats');
				}

			}

		}
		$this->load->view('superadmin/legal_formats');
	}


	//blog...
public function blog()
{
    if ($this->input->post()) {

        $slug = url_title(trim($this->input->post('title', TRUE)), 'dash', true);
        $checkslug = checkslug("tbl_blog", $slug);

        $data = array(
            "title"   => $this->input->post('title', TRUE),
            "content" => $this->input->post('content', FALSE),
            "slug"    => $checkslug,
            "cat"     => $this->input->post('cat', TRUE)
        );

        // Check if image is uploaded
        if (!empty($_FILES['blogpic']['name'])) {
            $filename = $_FILES['blogpic']['tmp_name'];
            $publicId = rand(); // unique name for Cloudinary

try {
    $uploadResult = \Cloudinary\Uploader::upload($filename, [
        'public_id' => $publicId,
        'folder'    => 'proclee/'
    ]);

    // Log Cloudinary response for debugging
    log_message('error', print_r($uploadResult, true));

    if (isset($uploadResult['secure_url']) && !empty($uploadResult['secure_url'])) {
        $data['blogpic'] = $uploadResult['secure_url']; // Save URL only
    } else {
        throw new \Exception("Cloudinary did not return a secure_url");
    }

} catch (\Exception $e) {
    $this->session->set_flashdata('msg', '<p style="color:red;">Image upload failed: ' . $e->getMessage() . '</p>');
    redirect(admin_url() . 'blog');
}


        } else {
            $this->session->set_flashdata('msg', '<p style="color:red;">Please select an image!</p>');
            redirect(admin_url() . 'blog');
        }

      
        $rw = $this->Mainmodel->adddata("tbl_blog", $data);

        if ($rw) {
            $this->session->set_flashdata('msg', '<p style="color:green;">Record added successfully!</p>');
        } else {
            $this->session->set_flashdata('msg', '<p style="color:red;">Record could not be added!</p>');
        }

        redirect(admin_url() . 'blog');

    } else {
        $data['getblog'] = $this->Mainmodel->getdata("tbl_blog", array('id !=' => ''), 'desc', 'id');
        $this->load->view('superadmin/blog', $data);
    }
}

public function property_leatest_news()
{
    if ($this->input->post()) {
        $slug = url_title(trim($this->input->post('title', TRUE)), 'dash', true);
        $checkslug = checkslug("tbl_property_news", $slug);

        $data = array(
            "title" => $this->input->post('title', TRUE),
            "news_paper" => $this->input->post('news_paper', TRUE),
            "slug" => $checkslug,
            "city_id" => $this->input->post('city_id', TRUE),
            "date" => $this->input->post('date', TRUE)
        );

        if (!empty($_FILES['blogpic']['name'])) {
            log_message('error', 'Blogpic file detected: ' . $_FILES['blogpic']['name']);

            $tmp_name = $_FILES['blogpic']['tmp_name'];
            $cloud_slug = rand();

            // Cloudinary upload
            try {
                $cloud_result = \Cloudinary\Uploader::upload($tmp_name, [
                    'public_id' => $cloud_slug,
                    'folder' => 'proclee/'
                ]);
                log_message('error', 'Cloudinary upload success: ' . json_encode($cloud_result));
            } catch (Exception $e) {
                log_message('error', 'Cloudinary upload failed: ' . $e->getMessage());
            }

            // Local upload folder path
            $folder = FCPATH . 'allimgs/home_images/propertynews/';
            log_message('error', 'Local upload folder path: ' . $folder . ' | Writable? ' . (is_writable($folder) ? 'Yes' : 'No'));

            $local_img = $this->fileuplod('blogpic', array(
                'upload_path' => $folder,
                'allowed_types' => 'gif|jpg|png|jpeg|webp',
                'max_size' => '50000'
            ));

            if (isset($local_img['error'])) {
                log_message('error', 'Local upload failed: ' . $local_img['error']);
                $this->session->set_flashdata('msg', '<p style="color:red;">' . $local_img['error'] . '</p>');
                redirect(admin_url() . 'property_leatest_news');
            } else {
                log_message('error', 'Local upload success: ' . json_encode($local_img));
                $data['pn_img'] = $local_img; // Save file name/path
            }
        } else {
            log_message('error', 'No image file selected.');
            $this->session->set_flashdata('msg', '<p style="color: red;">Please select an image!</p>');
            redirect(admin_url() . 'property_leatest_news');
        }

        // Save to DB
        $rw = $this->Mainmodel->adddata("tbl_property_news", $data);
        if ($rw) {
            log_message('error', 'Record added successfully: ' . json_encode($data));
            $this->session->set_flashdata('msg', '<p style="color: green;">Record added successfully!</p>');
        } else {
            log_message('error', 'Record did not update: ' . json_encode($data));
            $this->session->set_flashdata('msg', '<p style="color: red;">Record did not update!</p>');
        }
        redirect(admin_url() . 'property_leatest_news');

    } else {
        $data['getpropertyNews'] = $this->Mainmodel->getdata("tbl_property_news", ['id!=' => ''], 'desc', 'id');
        $data['cities'] = $this->Mainmodel->getdata("tbl_city", ['st_id=' => 1], 'asc', 'cid');
        $this->load->view('superadmin/property_leatest_news', $data);
    }
}


public function property_latest_news_edit()
{
    $get = $this->input->get('id');
    $id = base64_decode($get);

    if ($this->input->post()) {
        $slug = url_title(trim($this->input->post('title', TRUE)), 'dash', true);
        $checkslug = checkslug("tbl_property_news", $slug);

        $data = array(
            "title"      => $this->input->post('title', TRUE),
            "news_paper" => $this->input->post('news_paper', TRUE),
            "city_id"    => $this->input->post('city_id', TRUE),
            "date"       => $this->input->post('date', TRUE),
            "slug"       => $checkslug,
        );

        if (!empty($_FILES['blogpic']['name'])) {
            log_message('error', 'Blogpic file detected: ' . $_FILES['blogpic']['name']);
            log_message('error', 'Detected MIME type: ' . $_FILES['blogpic']['type']);

            // Cloudinary upload (unchanged)
            $tmp_name = $_FILES['blogpic']['tmp_name'];
            $cloud_slug = rand();
            try {
                $cloud_result = \Cloudinary\Uploader::upload($tmp_name, [
                    'public_id' => $cloud_slug,
                    'folder'    => 'proclee/'
                ]);
                log_message('error', 'Cloudinary upload success: ' . json_encode($cloud_result));
            } catch (Exception $e) {
                log_message('error', 'Cloudinary upload failed: ' . $e->getMessage());
            }

            // Local upload config with upper/lowercase allowed types to avoid case issues
            $upload_config = array(
                'upload_path'   => FCPATH . 'allimgs/home_images/propertynews/',
                'allowed_types' => 'gif|jpg|jpeg|png|webp|WEBP|JPEG|JPG|PNG|GIF',
                'max_size'      => '50000'
            );
            log_message('error', 'Local upload config: ' . json_encode($upload_config));

            $local_img = $this->fileuplod('blogpic', $upload_config);

            if (isset($local_img['error'])) {
                log_message('error', 'Local upload failed: ' . $local_img['error']);
                $this->session->set_flashdata('err', $local_img['error']);
                redirect(admin_url() . 'property_latest_news_edit/?id=' . $get);
            } else {
                log_message('error', 'Local upload success: ' . json_encode($local_img));
                $data['pn_img'] = $local_img;
            }
        } else {
            $data['pn_img'] = $this->input->post('oldimg', TRUE);
        }

        // Update DB (unchanged)
        $updated = $this->Mainmodel->updatedata("tbl_property_news", array("id" => $id), $data);
        if ($updated) {
            log_message('error', 'Record updated successfully: ' . json_encode($data));
            $this->session->set_flashdata('msg', '<p class="text-success fw-bold text-uppercase">Record updated successfully!</p>');
        } else {
            log_message('error', 'Record update failed: ' . json_encode($data));
            $this->session->set_flashdata('err', '<p class="text-danger fw-bold text-uppercase">Record did not update!</p>');
        }
        redirect(admin_url() . 'property_latest_news_edit/?id=' . $get);
    }

    // Load existing data (unchanged)
    $data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_property_news", array("id" => $id));
    $data['cities'] = $this->Mainmodel->getdata("tbl_city", ['st_id=' => 1], 'asc', 'cid');
    $this->load->view('superadmin/property_latest_news_edit', $data);
}



	public function deleteproperty_leatest_news()
	{
		$id = $this->input->get('id');
		$rd = $this->Mainmodel->gettablerow("tbl_property_news", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_property_news", "id", $id);
		if ($result) {
			unlink('./allimgs/home_images/propertynews/' . $rd->pn_img);
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'property_leatest_news');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'property_leatest_news');
		}
	}

	public function home_testimonial()
	{

		if ($this->input->post()) {

			$slug = url_title(trim($this->input->post('title', TRUE)), 'dash', true);
			$checkslug = checkslug("tbl_home_testimonial", $slug);

			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"slug" => $checkslug,
				"designation" => $this->input->post('designation', TRUE)

			);

			if (!empty($_FILES['blogpic']['name'])) {
				$filnename = $_FILES['blogpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				$data['blogpic'] = $resss['public_id'];

				$img = $this->fileuplod('blogpic', array('upload_path' => './allimgs/home_images/home_testimonial/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));
				$data['blogpic'] = $img;
			} else {
				$this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Please Select an Image !!</p>');
				redirect(admin_url() . 'home_testimonial');
			}

			$rw = $this->Mainmodel->adddata("tbl_home_testimonial", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'home_testimonial');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'home_testimonial');
			}
		} else {
			$data['getblog'] = $this->Mainmodel->getdata("tbl_home_testimonial", array('id!=' => ''), 'desc', 'id');
			$this->load->view('superadmin/home_testimonial', $data);
		}
	}


	public function home_testimonial_edit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"designation" => $this->input->post('designation', TRUE)
			);

			if (!empty($_FILES['blogpic']['name'])) {
				$img = $this->fileuplod('blogpic', array('upload_path' => './allimgs/home_images/home_testimonial/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));
				$data['blogpic'] = $img;
			}

			$rw = $this->Mainmodel->updatedata("tbl_home_testimonial", array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'home_testimonial');
			} else {
				$this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'home_testimonial_edit/?id=' . $get);
			}
		}
		$data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_home_testimonial", array("id" => $id));
		$this->load->view('superadmin/home_testimonial_edit', $data);
	}


	public function deletehome_testimonial()
	{
		$id = $this->input->get('id');
		$rd = $this->Mainmodel->gettablerow("tbl_home_testimonial", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_home_testimonial", "id", $id);
		if ($result) {
			unlink('./allimgs/home_images/home_testimonial/' . $rd->pn_img);
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'home_testimonial');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'home_testimonial');
		}
	}


	public function loan_consultant()
	{
		if ($this->input->post()) {

			// $slug = url_title(trim($this->input->post('name', TRUE)), 'dash', true);
			// $checkslug = checkslug("tbl_loan_consultant", $slug);

			/*$data = array(
				"name" => $this->input->post('loan_consultent_name', TRUE),
				"phone" => $this->input->post('loan_consultent_phone', TRUE),
				"email" => $this->input->post('loan_consultent_email', TRUE),
				"house_no" => $this->input->post('loan_consultent_house', TRUE),
				"colony_name" => $this->input->post('loan_consultent_colony', TRUE),
				"ward_no" => $this->input->post('loan_consultent_ward', TRUE),
				"tehsil" => $this->input->post('loan_consultent_tehsil', TRUE),
				"state" => $this->input->post('state_id'),
				"city" => $this->input->post('city'),
				"address" => $this->input->post('loan_consultent_address'),
			);*/

			$data = array(
				"dsa_name" => $this->input->post('loan_consultent_name', TRUE),
				"contact_no" => $this->input->post('loan_consultent_phone', TRUE),
				"email_id" => $this->input->post('loan_consultent_email', TRUE),
				"plot_no" => $this->input->post('loan_consultent_house', TRUE),
				"colony_name" => $this->input->post('loan_consultent_colony', TRUE),
				"ward_no" => $this->input->post('loan_consultent_ward', TRUE),
				"tehsil" => $this->input->post('loan_consultent_tehsil', TRUE),
				"state_id" => $this->input->post('state_id'),
				"city_id" => $this->input->post('city'),
				"address" => $this->input->post('loan_consultent_address'),
			);


			// "slug" => $checkslug,
			// "document" => $this->input->post('loan_consultent_address', TRUE),

			if (!empty($_FILES['panpic']['name'])) {
				$filnename = $_FILES['panpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				$data1['pan'] = $resss['public_id'];

				$img = $this->fileuplod('panpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['pan'] = $img;
			}


			if (!empty($_FILES['aadhar']['name'])) {
				$filnename = $_FILES['aadhar']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				$data1['aadhar'] = $resss['aadhar'];

				$img = $this->fileuplod('aadhar', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['aadhar'] = $img;
			}


			if (!empty($_FILES['bank']['name'])) {
				$filnename = $_FILES['bank']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				$data1['bank'] = $resss['public_id'];

				$img = $this->fileuplod('bank', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['bank'] = $img;
			}


			if (!empty($_FILES['other']['name'])) {
				$filnename = $_FILES['other']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				$data1['other'] = $resss['public_id'];

				$img = $this->fileuplod('other', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['other'] = $img;
			}



			if (empty($this->input->post('loan_consultent_name'))) {
				$this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Name Should Not blank </p>');
				redirect(admin_url() . 'loan_consultant');

			}

			//$rw = $this->Mainmodel->adddata("tbl_loan_consultant", $data);
			$rw = $this->Mainmodel->adddata("tbl_dsa_list", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'loan_consultant');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'loan_consultant');
			}

		} else {
			$data['city'] = $this->Mainmodel->getmytable("tbl_city");
			$data['states'] = $this->Mainmodel->getmytable("tbl_state");
			$data['loan'] = $this->Mainmodel->getdata("tbl_dsa_list", array('id!=' => ''), 'desc', 'id');
			$this->load->view('superadmin/loan_consultant_data_upload', $data);
		}
	}



	public function rera_litigation()
	{
		if ($this->input->post()) {

			// $slug = url_title(trim($this->input->post('name', TRUE)), 'dash', true);
			// $checkslug = checkslug("tbl_loan_consultant", $slug);

			$data = array(
				"project_name" => $this->input->post('project_name'),
				"khasra_no" => $this->input->post('khasra_no'),
				"patwari_halka_no" => $this->input->post('patwari_halka_no'),
				"colony_name" => $this->input->post('project_colony'),
				"project_state_id	" => $this->input->post('project_state_id'),
				"project_city_id" => $this->input->post('project_city_id'),
				"project_tehsil" => $this->input->post('project_tehsil'),
				"project_address" => $this->input->post('project_address'),
			);


			// "slug" => $checkslug,
			// "document" => $this->input->post('loan_consultent_address', TRUE),

			// if (!empty($_FILES['blogpic']['name'])) {
			// 	$filnename = $_FILES['blogpic']['tmp_name'];
			// 	$slug = rand();
			// 	$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
			// 	$data['blogpic'] = $resss['public_id'];

			// 	$img = $this->fileuplod('blogpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
			// 	$data['blogpic'] = $img;
			// }


			// if (!empty($_FILES['aadhar']['name'])) {
			// 	$filnename = $_FILES['aadhar']['tmp_name'];
			// 	$slug = rand();
			// 	$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
			// 	$data['aadhar'] = $resss['aadhar'];

			// 	$img = $this->fileuplod('aadhar', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
			// 	$data['aadhar'] = $img;
			// }


			// if (!empty($_FILES['bank']['name'])) {
			// 	$filnename = $_FILES['bank']['tmp_name'];
			// 	$slug = rand();
			// 	$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
			// 	$data['bank'] = $resss['public_id'];

			// 	$img = $this->fileuplod('bank', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
			// 	$data['bank'] = $img;
			// }


			// if (!empty($_FILES['other']['name'])) {
			// 	$filnename = $_FILES['other']['tmp_name'];
			// 	$slug = rand();
			// 	$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
			// 	$data['other'] = $resss['public_id'];

			// 	$img = $this->fileuplod('other', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
			// 	$data['other'] = $img;
			// }



			if (empty($this->input->post('project_name'))) {
				$this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Project  Name Should Not blank !!</p>');
				redirect(admin_url() . 'rera_litigation');

			}

			$rw = $this->Mainmodel->adddata("tbl_rera_litigation", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Save successfully !!</p>');
				redirect(admin_url() . 'rera_litigation');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not Save !!</p>');
				redirect(admin_url() . 'rera_litigation');
			}

		} else {
			$data['states'] = $this->Mainmodel->getmytable("tbl_state");
			$data['city'] = $this->Mainmodel->getmytable("tbl_city");
			$data['litigation'] = $this->Mainmodel->getdata("tbl_rera_litigation", array('status=' => 0), 'desc', 'id');
			$this->load->view('superadmin/rera_litigation_uploaddata', $data);
		}
	}




	public function advocate_legal_advisor()
	{
		ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
		if ($this->input->post()) {

			// $slug = url_title(trim($this->input->post('name', TRUE)), 'dash', true);
			// $checkslug = checkslug("tbl_loan_consultant", $slug);

			$data = array(
				"name" => $this->input->post('name'),
				"cno" => $this->input->post('mobile'),
				"email_id" => $this->input->post('email'),
				//"house_no" => $this->input->post('house_no'),
				//"colony_name" => $this->input->post('colony'),
				//"ward_no" => $this->input->post('ward_no'),
				"state_id" => $this->input->post('state_id'),
				"city" => $this->input->post('city_id'),
				//"tehsil" => $this->input->post('tehsil'),
				"address" => $this->input->post('address')
			);

			// "plot_no" => $this->input->post('pan_doc_status'),
			// "user_state" => $this->input->post('aadhar_doc_status'),
			// "user_colony" => $this->input->post('rera_doc_status'),
			// "user_city" => $this->input->post('other_doc_status'),

			// "slug" => $checkslug,
			// "document" => $this->input->post('loan_consultent_address', TRUE),

			if (!empty($_FILES['panpic']['name'])) {
				$filnename = $_FILES['panpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['panpic'] = $resss['public_id'];

				$img = $this->fileuplod('panpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['pan'] = $img;
			}


			if (!empty($_FILES['aadharpic']['name'])) {
				$filnename = $_FILES['aadharpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['aadharpic'] = $resss['public_id'];

				$img = $this->fileuplod('aadharpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['aadhar'] = $img;
			}


			if (!empty($_FILES['sanad_copy']['name'])) {
				$filnename = $_FILES['sanad_copy']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['rerapic'] = $resss['public_id'];

				$img = $this->fileuplod('sanad_copy', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['sanad_copy'] = $img;
			}


			if (!empty($_FILES['otherpic']['name'])) {
				$filnename = $_FILES['otherpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['otherpic'] = $resss['public_id'];

				$img = $this->fileuplod('otherpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['court_bar'] = $img;
			}



			if (empty($this->input->post('name'))) {
				$this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Name Should Not blank </p>');
				redirect(admin_url() . 'advocate_legal_advisor');

			}
			// print_r($data);
			// die;

			$rw = $this->Mainmodel->adddata("tbl_members", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'advocate_legal_advisor');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'advocate_legal_advisor');
			}

		} else {
			$data['states'] = $this->Mainmodel->getmytable("tbl_state");
			//$data['loan'] = $this->Mainmodel->getdata("tbl_members", array('m_id !=' => ''), 'desc', 'm_id');
			$this->load->view('superadmin/advocate_legal_advisor', $data);
		}
	}

	public function get_advocate_list()
{
    $limit  = $this->input->post('length');
    $start  = $this->input->post('start');
    $draw   = $this->input->post('draw');

    $this->db->select('tbl_members.*, tbl_city.name as city_name');
    $this->db->from('tbl_members');
    $this->db->join('tbl_city', 'tbl_city.cid = tbl_members.city', 'left');
    $this->db->order_by('tbl_members.m_id', 'DESC');
    $this->db->limit($limit, $start);

    $query = $this->db->get();
    $data = $query->result();

    $total = $this->db->count_all('tbl_members');

    $result = [];
    $no = $start;

    foreach ($data as $row) {
        $no++;

        $result[] = [
            $no,
            $row->name,
            $row->email_id,
            $row->cno,
            $row->state_id,
            $row->city_name,   // ✅ Now city name aayega
            $row->address,
            '<a href="'.admin_url('advocate_legal_advisor_edit/?id='.base64_encode($row->m_id)).'" class="btn btn-info btn-sm">Edit</a>
             <a href="'.admin_url('advocate_legal_advisor_delete/?id='.$row->m_id).'" class="btn btn-danger btn-sm">Delete</a>'
        ];
    }

    echo json_encode([
        "draw" => intval($draw),
        "recordsTotal" => $total,
        "recordsFiltered" => $total,
        "data" => $result
    ]);
}





	public function real_estate_consultant()
	{
		if ($this->input->post()) {

			// $slug = url_title(trim($this->input->post('name', TRUE)), 'dash', true);
			// $checkslug = checkslug("tbl_loan_consultant", $slug);

			$data = array(
				"name" => $this->input->post('name'),
				"contact_no" => $this->input->post('mobile'),
				"email_id" => $this->input->post('email'),
				"plot_no" => $this->input->post('house_no'),
				"colony_name" => $this->input->post('colony'),
				//"ward_no" => $this->input->post('ward_no'),
				"state_id" => $this->input->post('state_id'),
				"disttrict" => $this->input->post('city_id'),
				"city_id" => $this->input->post('city_id'),
				"tehsil" => $this->input->post('tehsil'),
				"address" => $this->input->post('address')
			);

			// "plot_no" => $this->input->post('pan_doc_status'),
			// "user_state" => $this->input->post('aadhar_doc_status'),
			// "user_colony" => $this->input->post('rera_doc_status'),
			// "user_city" => $this->input->post('other_doc_status'),

			// "slug" => $checkslug,
			// "document" => $this->input->post('loan_consultent_address', TRUE),

			if (!empty($_FILES['panpic']['name'])) {
				$filnename = $_FILES['panpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['panpic'] = $resss['public_id'];

				$img = $this->fileuplod('panpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['pan'] = $img;
			}


			if (!empty($_FILES['aadharpic']['name'])) {
				$filnename = $_FILES['aadharpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['aadharpic'] = $resss['public_id'];

				$img = $this->fileuplod('aadharpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['aadhar'] = $img;
			}


			if (!empty($_FILES['rera_registration']['name'])) {
				$filnename = $_FILES['rera_registration']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['rerapic'] = $resss['public_id'];

				$img = $this->fileuplod('rera_registration', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['rera_registration'] = $img;
			}


			if (!empty($_FILES['otherpic']['name'])) {
				$filnename = $_FILES['otherpic']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				// $data['otherpic'] = $resss['public_id'];

				$img = $this->fileuplod('otherpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
				$data['any_other'] = $img;
			}



			if (empty($this->input->post('name'))) {
				$this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Name Should Not blank </p>');
				redirect(admin_url() . 'loan_consultant');

			}
			// print_r($data);
			// die;

			$rw = $this->Mainmodel->adddata("tbl_rera_agents", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'real_estate_consultant');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'real_estate_consultant');
			}

		} else {
			$data['states'] = $this->Mainmodel->getmytable("tbl_state");
			$data['real_estate'] = $this->Mainmodel->getdata("tbl_rera_agents", array('id!=' => ''), 'desc', 'id');
			$this->load->view('superadmin/real_estate_uploaddata', $data);
		}
	}

	public function deleteblog()
	{
		$id = $this->input->get('id');
		$rd = $this->Mainmodel->gettablerow("tbl_blog", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_blog", "id", $id);
		if ($result) {
			unlink('./uploads/proclee/' . $rd->blogpic);
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'blog');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'blog');
		}
	}


	public function rera_litigationdelete()
	{
		$id = $this->input->get('id');
		$rd = $this->Mainmodel->gettablerow("tbl_rera_litigation", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_rera_litigation", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'rera_litigation');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'rera_litigation');
		}
	}



	public function advocate_legal_advisor_delete()
	{
		$id = $this->input->get('id');
		$rd = $this->Mainmodel->gettablerow("tbl_members", array("m_id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_members", "m_id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'advocate_legal_advisor');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'advocate_legal_advisor');
		}
	}

	public function real_estate_consultant_delete()
	{
		$id = $this->input->get('id');
		$rd = $this->Mainmodel->gettablerow("tbl_rera_agents", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_rera_agents", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'real_estate_consultant');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'real_estate_consultant');
		}
	}

	public function loan_consultantdelete()
	{
		$id = $this->input->get('id');
		$rd = $this->Mainmodel->gettablerow("tbl_loan_consultant", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_loan_consultant", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'loan_consultant');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'loan_consultant');
		}
	}

public function blogedit()
{
    $get = $this->input->get('id');
    $id = base64_decode($get);

    if ($this->input->post()) {
        $data = array(
            "title"   => $this->input->post('title', TRUE),
            "content" => $this->input->post('content', FALSE),
            "cat"     => $this->input->post('cat', TRUE)
        );

        // If a new image is uploaded
        if (!empty($_FILES['blogpic']['name'])) {
            $filename = $_FILES['blogpic']['tmp_name'];
            $publicId = rand(); // generate unique name for Cloudinary

            try {
                $uploadResult = \Cloudinary\Uploader::upload($filename, [
                    'public_id' => $publicId,
                    'folder'    => 'proclee/'
                ]);

                log_message('error', print_r($uploadResult, true));

                if (isset($uploadResult['secure_url']) && !empty($uploadResult['secure_url'])) {
                    $data['blogpic'] = $uploadResult['secure_url'];

                    // Delete old image from Cloudinary if exists
                    $oldImg = $this->input->post('oldimg');
                    if (!empty($oldImg)) {
                        try {
                            // Extract public_id from old image URL if needed
                            $parsedUrl = parse_url($oldImg);
                            $path = pathinfo($parsedUrl['path']);
                            $oldPublicId = 'proclee/' . $path['filename'];

                            \Cloudinary\Uploader::destroy($oldPublicId);
                        } catch (\Exception $ex) {
                            log_message('error', 'Cloudinary delete failed: ' . $ex->getMessage());
                        }
                    }
                } else {
                    throw new \Exception("Cloudinary did not return a secure_url");
                }
            } catch (\Exception $e) {
                $this->session->set_flashdata('msg', '<p style="color:red;">Image upload failed: ' . $e->getMessage() . '</p>');
                redirect(admin_url() . 'blogedit/?id=' . $get);
            }
        }

        // Update record
        $rw = $this->Mainmodel->updatedata("tbl_blog", array("id" => $id), $data);
        if ($rw) {
            $this->session->set_flashdata('msg', '<p style="color:green;">Record updated successfully!</p>');
            redirect(admin_url() . 'blog');
        } else {
            $this->session->set_flashdata('msg', '<p style="color:red;">Record did not update!</p>');
            redirect(admin_url() . 'blogedit/?id=' . $get);
        }
    }

    $data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_blog", array("id" => $id));
    $this->load->view('superadmin/blogedit', $data);
}




	public function rera_litigationedit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"project_name" => $this->input->post('project_name'),
				"khasra_no" => $this->input->post('khasra_no'),
				"patwari_halka_no" => $this->input->post('patwari_halka_no'),
				"colony_name" => $this->input->post('project_colony'),
				"project_state_id	" => $this->input->post('project_state_id'),
				"project_city_id" => $this->input->post('project_city_id'),
				"project_tehsil" => $this->input->post('project_tehsil'),
				"project_address" => $this->input->post('project_address'),
				"name_of_searcher" => $this->input->post('name'),
				"mobile_no_searcher" => $this->input->post('mobile'),
				"plot_no" => $this->input->post('plot_no'),
				"user_state" => $this->input->post('user_state_id'),
				"user_colony" => $this->input->post('colony'),
				"user_city" => $this->input->post('user_city_id'),
				"user_tehsil" => $this->input->post('tehsil'),
				"user_address" => $this->input->post('address'),
			);



			//    if (!empty($_FILES['blogpic']['name'])) {
			// $img = $this->fileuplod('blogpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));
			// $filnename = $_FILES['blogpic']['tmp_name'];
			// $slug = rand();
			// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
			// $data['blogpic']  = $resss['public_id'];
			// $og=$this->input->post('oldimg');
			// \Cloudinary\Uploader::destroy($og);	
			//    }


			$rw = $this->Mainmodel->updatedata("tbl_rera_litigation", array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'rera_litigation');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'rera_litigationedit/?id=' . $get);
			}

		}
		$data['states'] = $this->Mainmodel->getmytable("tbl_state");
		$data['city'] = $this->Mainmodel->getmytable("tbl_city");
		$data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_rera_litigation", array("id" => $id));
		$this->load->view('superadmin/rera_litigationedit', $data);


	}


	public function loan_consultantedit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"name" => $this->input->post('loan_consultent_name', TRUE),
				"phone" => $this->input->post('loan_consultent_phone', TRUE),
				"email" => $this->input->post('loan_consultent_email', TRUE),
				"house_no" => $this->input->post('loan_consultent_house', TRUE),
				"colony_name" => $this->input->post('loan_consultent_colony', TRUE),
				"ward_no" => $this->input->post('loan_consultent_ward', TRUE),
				"tehsil" => $this->input->post('loan_consultent_tehsil', TRUE),
				"state" => $this->input->post('state_id'),
				"city" => $this->input->post('city'),
				"address" => $this->input->post('loan_consultent_address'),
			);



			//    if (!empty($_FILES['blogpic']['name'])) {
			// $img = $this->fileuplod('blogpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));
			// $filnename = $_FILES['blogpic']['tmp_name'];
			// $slug = rand();
			// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
			// $data['blogpic']  = $resss['public_id'];
			// $og=$this->input->post('oldimg');
			// \Cloudinary\Uploader::destroy($og);	
			//    }


			$rw = $this->Mainmodel->updatedata("tbl_loan_consultant", array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'loan_consultant');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'loan_consultant/?id=' . $get);
			}

		}
		$data['city'] = $this->Mainmodel->getmytable("tbl_city");
		$data['states'] = $this->Mainmodel->getmytable("tbl_state");
		$data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_loan_consultant", array("id" => $id));
		$this->load->view('superadmin/loan_consultant_edit', $data);


	}



	
	public function advocate_legal_advisor_edit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"name" => $this->input->post('name'),
				"cno" => $this->input->post('mobile'),
				"email_id" => $this->input->post('email'),
				//"house_no" => $this->input->post('house_no'),
				//"colony_name" => $this->input->post('colony'),
				//"ward_no" => $this->input->post('ward_no'),
				"state_id" => $this->input->post('state_id'),
				"city" => $this->input->post('city_id'),
				//"tehsil" => $this->input->post('tehsil'),
				"address" => $this->input->post('address')
			);



			//    if (!empty($_FILES['blogpic']['name'])) {
			// $img = $this->fileuplod('blogpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));
			// $filnename = $_FILES['blogpic']['tmp_name'];
			// $slug = rand();
			// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
			// $data['blogpic']  = $resss['public_id'];
			// $og=$this->input->post('oldimg');
			// \Cloudinary\Uploader::destroy($og);	
			//    }


			$rw = $this->Mainmodel->updatedata("tbl_members", array("m_id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'advocate_legal_advisor');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'advocate_legal_advisor_edit/?id='. $get);
			}

		}
		$data['city'] = $this->Mainmodel->getmytable("tbl_city");
		$data['states'] = $this->Mainmodel->getmytable("tbl_state");
		$data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_members", array("m_id" => $id));
		$this->load->view('superadmin/advocate_legal_advisor_edit', $data);
	}
	


	public function real_estate_consultant_edit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"name" => $this->input->post('name'),
				"contact_no" => $this->input->post('mobile'),
				"email_id" => $this->input->post('email'),
				"plot_no" => $this->input->post('house_no'),
				"colony_name" => $this->input->post('colony'),
				//"ward_no" => $this->input->post('ward_no'),
				"state_id" => $this->input->post('state_id'),
				"city_id" => $this->input->post('city_id'),
				"tehsil" => $this->input->post('tehsil'),
				"address" => $this->input->post('address')
			);

			//    if (!empty($_FILES['blogpic']['name'])) {
			// $img = $this->fileuplod('blogpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));
			// $filnename = $_FILES['blogpic']['tmp_name'];
			// $slug = rand();
			// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
			// $data['blogpic']  = $resss['public_id'];
			// $og=$this->input->post('oldimg');
			// \Cloudinary\Uploader::destroy($og);	
			//    }


			$rw = $this->Mainmodel->updatedata("tbl_rera_agents", array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'real_estate_consultant');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update .!!</p>');
				redirect(admin_url() . 'real_estate_consultant_edit/?id='.$get.'');
			}

		}
		$data['states'] = $this->Mainmodel->getmytable("tbl_state");
		
		$data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_rera_agents", array("id" => $id));
		$this->load->view('superadmin/real_estate_consultant_edit', $data);
	}
	
	//webfaq
	public function webfaq()
	{
		if ($this->input->post()) {
			$data = array(
				"name" => $this->input->post('name', TRUE),
				"short_desp" => $this->input->post('short_desp', TRUE)
			);

			$rw = $this->Mainmodel->adddata("tbl_webfaq", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'webfaq');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'webfaq');
			}
		} else {
			$data['getallhow'] = $this->Mainmodel->getdata("tbl_webfaq", array('status' => 1));
			$this->load->view('superadmin/webfaq', $data);
		}
	}

	public function deletwebfaq()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);

		$result = $this->Mainmodel->deleterrow("tbl_webfaq", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'webfaq');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'webfaq');
		}
	}

	public function webfaqedit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"name" => $this->input->post('name', TRUE),
				"short_desp" => $this->input->post('short_desp', TRUE)
			);
			$rw = $this->Mainmodel->updatedata("tbl_webfaq", array('id' => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record updated successfully !!</p>');
				redirect(admin_url() . 'webfaq');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'webfaqedit/?id=' . $get);
			}
		}
		$data['getrwp'] = $this->Mainmodel->gettablerow("tbl_webfaq", array('id' => $id));
		$this->load->view('superadmin/webfaqedit', $data);
	}
	public function contact_us_detail()
	{
		$data['gethpvideo'] = $this->Mainmodel->getdata("tbl_contact", array('status' => 1), 'desc', 'id');
		$this->load->view('superadmin/contact_us_detail', $data);
	}
	
	public function feedback_detail()
	{
		$data['getfeedback'] = $this->Mainmodel->getdata("tbl_feedback", array(), 'desc', 'id');
		$this->load->view('superadmin/feedback_detail', $data);
	}

	public function delete_feedback()
	{
		$id = $this->input->get('id');

		if ($id) {
			$this->db->where('id', $id);
			$deleted = $this->db->delete('tbl_feedback'); 

			if ($deleted) {
				$this->session->set_flashdata('success', 'Feedback deleted successfully.');
			} else {
				$this->session->set_flashdata('error', 'Failed to delete feedback.');
			}
		} else {
			$this->session->set_flashdata('error', 'Invalid feedback ID.');
		}

		redirect(admin_url('feedback_detail')); 
	}

	public function terms()
	{
		if ($this->input->post()) {
			$data = array("termscondition" => $this->input->post('termscondition', TRUE));
			$rw = $this->Mainmodel->updatedata("tbl_about", array('id' => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'terms');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'terms');
			}
		}
		$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
		$this->load->view('superadmin/terms', $data);
	}
	//terms...


	//privacy...
	public function privacy()
	{
		if ($this->input->post()) {
			$data = array("privacy_policy" => $this->input->post('privacy_policy', TRUE));
			$rw = $this->Mainmodel->updatedata("tbl_about", array("id" => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'privacy');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'privacy');
			}
		}
		$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
		$this->load->view('superadmin/privacy', $data);
	}

	//refund_policy...
	public function refund_policy()
	{
		if ($this->input->post()) {
			$data = array("refund_policy" => $this->input->post('refund_policy', TRUE));
			$rw = $this->Mainmodel->updatedata("tbl_about", array("id" => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'refund_policy');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'refund_policy');
			}
		}
		$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
		$this->load->view('superadmin/refund_policy', $data);
	}

	//Footer
	public function footer_info()
	{
		if ($this->input->post('footer_desc')) {
			$data = array(

				"footer_desc" => $this->input->post('footer_desc'),
				"contact_desc1" => $this->input->post('contact_desc1'),
				"contact_desc2" => $this->input->post('contact_desc2'),
				"contact_desc3" => $this->input->post('contact_desc3')
			);




			if (!empty($_FILES['contact_desc1_img']['name'])) {
				$img = $this->fileuplod('contact_desc1_img', array('upload_path' => './allimgs/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));
				$data['contact_desc1_img'] = $img;


			}
			if (!empty($_FILES['contact_desc2_img']['name'])) {
				$img = $this->fileuplod('contact_desc2_img', array('upload_path' => './allimgs/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));

				$data['contact_desc2_img'] = $img;


			}
			if (!empty($_FILES['contact_desc3_img']['name'])) {
				$img = $this->fileuplod('contact_desc3_img', array('upload_path' => './allimgs/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));

				$data['contact_desc3_img'] = $img;

			}

			$rw = $this->Mainmodel->updatedata("footer_info", array("id" => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'footer_info');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'footer_info');
			}

		} else {
			$data['getrowabout'] = $this->Mainmodel->gettablerow("footer_info", array("id" => 1));
			//$data['getrow']=$this->Mainmodel->gettablerow("tbl_about_new",array("id"=>1));
			$this->load->view('superadmin/footer_info', $data);
		}
	}

	public function shiping_policy()
	{
		if ($this->input->post()) {
			$data = array("shiping_policy" => $this->input->post('shiping_policy', TRUE));
			$rw = $this->Mainmodel->updatedata("tbl_about", array("id" => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'shiping_policy');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'shiping_policy');
			}
		}

		$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
		$this->load->view('superadmin/shiping-policy', $data);
	}
	//privacy...
	public function disclaimer()
	{
		if ($this->input->post()) {
			$data = array("disclaimer" => $this->input->post('disclaimer', TRUE));
			$rw = $this->Mainmodel->updatedata("tbl_about", array('id' => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'disclaimer');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'disclaimer');
			}
		}
		$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
		$this->load->view('superadmin/disclaimer', $data);
	}
	//terms...

	public function career()
	{

		if ($this->input->post()) {
			$data = array("career" => $this->input->post('career', TRUE));
			$rw = $this->Mainmodel->updatedata("tbl_about", array('id' => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'career');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'career');
			}
		}

		$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
		$this->load->view('superadmin/career', $data);
	}

	public function career_customer()
	{
		$cust_data['cusdetails'] = $this->Mainmodel->getdata("tbl_career", array("active" => 1), 'desc', 'id');
		$this->load->view('superadmin/career_customer', $cust_data);
	}



	//ABout...
	public function aboutus()
	{
		if ($this->input->post('title')) {
			$dataabout = array(
				"title" => $this->input->post('title', TRUE),
				"aboutdetail" => $this->input->post('aboutdetail'),
			);
			$rw = $this->Mainmodel->updatedata("tbl_about", array("id" => 1), $dataabout);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'aboutus');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'aboutus');
			}
		}
		if ($this->input->post('mission_des')) {
			$data = array(
				"mission_des" => $this->input->post('mission_des'),
				"vission_des" => $this->input->post('vission_des')
			);

			if (!empty($_FILES['vission_img']['name'])) {
				$filnename = $_FILES['vission_img']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				$data['vission_img'] = $resss['public_id'];

				$og = $this->input->post('oldimg');
				\Cloudinary\Uploader::destroy($og);
			}
			if (!empty($_FILES['mission_img']['name'])) {
				$filnename = $_FILES['mission_img']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/"));
				$data['mission_img'] = $resss['public_id'];
				$og = $this->input->post('oldimg');
				\Cloudinary\Uploader::destroy($og);
			}
			// if(!empty($_FILES['vission_img']['name'])){ 		
			// 	$config = array(
			// 		'upload_path' => "./uploads/",
			// 		'allowed_types' => "gif|jpg|jpeg|png",
			// 		'max_size' => "0"
			// 	);
			// 	$config['encrypt_name'] = TRUE;
			// 	$this->load->library('upload', $config);
			// 	if ($this->upload->do_upload('vission_img')){
			// 		$image_data = $this->upload->data(); 
			// 		$image=$image_data['file_name'];
			// 		$data['vission_img']=$image_data['file_name'];
			// 		$fold="allimgs";
			// 		//$data55 = resize11($image_data,1423,350,$fold);
			// 		unlink('./uploads/'.$image);
			// 		$dd=$this->input->post('oldimg');
			// 		if(!empty($dd)){
			// 			$og=$this->input->post('oldimg');
			// 			unlink('./uploads/allimgs/'.$og);
			// 		}
			// 	}else{
			// 		$this->session->set_flashdata('msg','<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Please Upload Image Only !!</p>');
			// 		redirect(admin_url().'aboutus');	
			// 	}
			// }

			// if(!empty($_FILES['mission_img']['name'])){ 		
			// 	$config = array(
			// 		'upload_path' => "./uploads/",
			// 		'allowed_types' => "gif|jpg|jpeg|png",
			// 		'max_size' => "0"
			// 	);
			// 	$config['encrypt_name'] = TRUE;
			// 	$this->load->library('upload', $config);
			// 	if ($this->upload->do_upload('mission_img')){
			// 		$image_data = $this->upload->data(); 
			// 		$image=$image_data['file_name'];
			// 		$data['mission_img']=$image_data['file_name'];
			// 		$fold="allimgs";
			// 		//$data55 = resize11($image_data,336,346,$fold);
			// 		unlink('./uploads/'.$image);
			// 		$dd1=$this->input->post('oldimg');
			// 		if(!empty($dd1)){
			// 			$og1=$this->input->post('oldimg');
			// 			unlink('./uploads/allimgs/'.$og1);
			// 		}
			// 	}else{
			// 		$this->session->set_flashdata('msg','<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Please Upload Image Only !!</p>');
			// 		redirect(admin_url().'aboutus');
			// 	}
			// }

			$rw = $this->Mainmodel->updatedata("tbl_about_new", array("id" => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'aboutus');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'aboutus');
			}
		} else {
			$data['getrowabout'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
			$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about_new", array("id" => 1));
			$this->load->view('superadmin/aboutus', $data);
		}
	}
	//aboutus...


	public function homebanner()
	{
		if ($this->input->post()) {
			$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
			$this->form_validation->set_rules('title1', 'Name', 'max_length[18]|trim');
			$this->form_validation->set_rules('title2', 'Name', 'max_length[13]|trim');
			$this->form_validation->set_rules('banner_link', 'Name', 'trim');
			if ($this->form_validation->run() == FALSE) {
				$data['getslider'] = $this->Mainmodel->getdata("tbl_banner");
				$this->load->view('superadmin/homebanner', $data);
			} else {
				// $data = array(
				// 	'link' => $this->input->post('banner_link'),
				// 	'title'=>$this->input->post('banner_title'),
				// 	'description'=>$this->input->post('description'),
				// 	'button_text'=>$this->input->post('buttontext'),
				// 	'app_slider'=>0
				// );	
				if (!empty($_FILES['file']['tmp_name'])) {
					$img = $this->fileuplod('file', array('upload_path' => './allimgs/home_images/banner/', 'allowed_types' => 'gif|jpg|png|jpeg|mp4', 'max_size' => '50000'));


					// $filnename = $_FILES['file']['tmp_name'];
					// $slug = rand();
					// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
					$data['slidepic'] = $img;
				} else {
					$this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Please Select an Image !!</p>');
					redirect(admin_url() . 'homebanner');
				}
				$rw = $this->Mainmodel->adddata("tbl_banner", $data);
				if ($rw) {
					$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
					redirect(admin_url() . 'homebanner');
				} else {
					$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
					redirect(admin_url() . 'homebanner');
				}
			}
		} else {
			$data['getslider'] = $this->Mainmodel->getdata("tbl_banner");
			$this->load->view('superadmin/homebanner', $data);
		}
	}



public function editbanner()
{
    $get = $this->input->get('id');
    $id = base64_decode($get);

    if ($this->input->post()) {
        $data = array(); // initialize data array

        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
        // $this->form_validation->set_rules('title1', 'Name', 'max_length[18]|trim');
        // $this->form_validation->set_rules('title2', 'Name', 'max_length[13]|trim');
        // $this->form_validation->set_rules('banner_link', 'Name', 'trim');
        // if ($this->form_validation->run() == FALSE){
        //  $data['presliderinfo'] = $this->Mainmodel->gettablerow('tbl_banner',array('id'=>$id));
        //  $data['getslider']=$this->Mainmodel->getdata("tbl_banner");    
        //  $this->load->view('superadmin/homebanneredit',$data);
        // }else{
        //  $data = array(
        //  'link' => $this->input->post('banner_link'),
        //  'app_slider' => 0,//$this->input->post('app_slider'),
        //  'title'=>$this->input->post('banner_title'),
        //  'description'=>$this->input->post('description'),
        //  'button_text'=>$this->input->post('buttontext'),
        // );

        // Always populate data array from form
        $data['link'] = $this->input->post('banner_link');
        $data['app_slider'] = 0; //$this->input->post('app_slider');
        $data['title'] = $this->input->post('banner_title');
        $data['description'] = $this->input->post('description');
        $data['button_text'] = $this->input->post('buttontext');

        if (!empty($_FILES['file']['tmp_name'])) {
            $img = $this->fileuplod('file', array(
                'upload_path' => './allimgs/home_images/banner/',
                'allowed_types' => 'gif|jpg|png|jpeg|webp|webm|mp4',
                'max_size' => '50000'
            ));

            $data['slidepic'] = $img;
            // $filnename = $_FILES['file']['tmp_name'];
            // $slug = rand();
            // $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
            // $data['slidepic']  = $resss['public_id'];
            // \Cloudinary\Uploader::destroy($this->input->post('old-slide'));
        }

        $rw = $this->Mainmodel->updatedata('tbl_banner', array('id' => $id), $data);
        if ($rw) {
            $this->session->set_flashdata('msg', '<p style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
            redirect(admin_url() . 'homebanner/?id=' . $get);
        } else {
            $this->session->set_flashdata('msg', '<p style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
            redirect(admin_url() . 'editbanner/?id=' . $get);
        }
        //}
    } else {
        $data['presliderinfo'] = $this->Mainmodel->gettablerow('tbl_banner', array('id' => $id));
        $data['getslider'] = $this->Mainmodel->getdata("tbl_banner");
        $this->load->view('superadmin/homebanneredit', $data);
    }
}


	public function deletebannerpic()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		$rd = $this->Mainmodel->gettablerow("tbl_banner", array("id" => $id));
		$result = $this->Mainmodel->deleterrow("tbl_banner", "id", $id);
		if ($result) {
			\Cloudinary\Uploader::destroy($rd->slidepic);
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'homebanner');
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'homebanner');
		}
	}
	//Home slider



	//home Services...
	public function homeservice()
	{
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"button_text" => $this->input->post('button_text', TRUE),
				"button_url" => $this->input->post('button_url', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {
				// $filnename = $_FILES['image']['tmp_name'];
				// $slug = rand();
				// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
				// $data['image']  = $resss['public_id'];

				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/services/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));

				$data['image'] = $img;
			}
			$rw = $this->Mainmodel->adddata("tbl_homeservice", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'homeservice');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'homeservice');
			}
		} else {
			$data['gethpvideo'] = $this->Mainmodel->getdata("tbl_homeservice");
			$this->load->view('superadmin/homeservices', $data);
		}
	}


	public function delhomeservice()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		$result = $this->Mainmodel->deleterrow("tbl_homeservice", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'homeservice');

		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'homeservice');
		}
	}


	public function homeserviceedit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"button_text" => $this->input->post('button_text', TRUE),
				"button_url" => $this->input->post('button_url', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {
				// $filnename = $_FILES['image']['tmp_name'];
				// $slug = rand();
				// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
				// $data['image']  = $resss['public_id'];
				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/services/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));

				$data['image'] = $img;

				// if($this->input->post('oldimage')){
				// 	$data['image'] = $this->input->post('oldimage');
				// }
			}
			$rw = $this->Mainmodel->updatedata("tbl_homeservice", array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'homeservice/?id=' . $get);
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'homeserviceedit/?id=' . $get);
			}
		}
		$data['gett_boxrow'] = $this->Mainmodel->gettablerow("tbl_homeservice", array("id" => $id));
		$this->load->view('superadmin/homeserviceedit', $data);
	}



	// Home USb
	public function homeusb()
	{
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"button_text" => $this->input->post('button_text', TRUE),
				"button_url" => $this->input->post('button_url', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {
				// $filnename = $_FILES['image']['tmp_name'];
				// $slug = rand();
				// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
				// $data['image']  = $resss['public_id'];

				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/usp/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));

				$data['image'] = $img;
			}
			$rw = $this->Mainmodel->adddata("tbl_homeusb", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'homeusb');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'homeusb');
			}
		} else {
			$data['gethpvideo'] = $this->Mainmodel->getdata("tbl_homeusb");
			$this->load->view('superadmin/homeusb', $data);
		}
	}


	public function delhomeusb()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		$result = $this->Mainmodel->deleterrow("tbl_homeusb", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'homeusb');

		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'homeusb');
		}
	}

	public function homeusbedit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"button_text" => $this->input->post('button_text', TRUE),
				"button_url" => $this->input->post('button_url', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {
				// $filnename = $_FILES['image']['tmp_name'];
				// $slug = rand();
				// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
				// $data['image']  = $resss['public_id'];

				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/usp/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));


				$data['image'] = $img;


				// if($this->input->post('oldimage')){
				//     $data['image']  = $this->input->post('oldimage');

				// }
				//\Cloudinary\Uploader::destroy($this->input->post('oldimage'));
			}

			$rw = $this->Mainmodel->updatedata("tbl_homeusb", array("id" => $id), $data);

			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'homeusb/?id=' . $get);
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'homeusbedit/?id=' . $get);
			}
		}
		$data['gett_boxrow'] = $this->Mainmodel->gettablerow("tbl_homeusb", array("id" => $id));
		$this->load->view('superadmin/homeusbedit', $data);
	}

	//// highlight service
	public function homeht_service()
	{
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"button_text" => $this->input->post('button_text', TRUE),
				"button_url" => $this->input->post('button_url', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {
				// $filnename = $_FILES['image']['tmp_name'];
				// $slug = rand();
				// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
				// $data['image']  = $resss['public_id'];

				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/services/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));


				$data['image'] = $img;

			}
			$rw = $this->Mainmodel->adddata("tbl_homeht_service", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'homeht_service');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'homeht_service');
			}
		} else {
			$data['gethpvideo'] = $this->Mainmodel->getdata("tbl_homeht_service");
			$this->load->view('superadmin/homeht_service', $data);
		}
	}


	public function delhomeht_service()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		$result = $this->Mainmodel->deleterrow("tbl_homeht_service", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'homeht_service');

		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'homeht_service');
		}
	}

	public function homeht_serviceedit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
				"button_text" => $this->input->post('button_text', TRUE),
				"button_url" => $this->input->post('button_url', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {
				// $filnename = $_FILES['image']['tmp_name'];
				// $slug = rand();
				// $resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/"));
				// $data['image']  = $resss['public_id'];
				// if($this->input->post('oldimage')){
				// 	\Cloudinary\Uploader::destroy($this->input->post('oldimage'));	
				// }
				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/services/', 'allowed_types' => 'gif|jpg|png|jpeg|webp', 'max_size' => '50000'));


				$data['image'] = $img;

			}
			$rw = $this->Mainmodel->updatedata("tbl_homeht_service", array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'homeht_service/?id=' . $get);
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'homeht_serviceedit/?id=' . $get);
			}
		}
		$data['gett_boxrow'] = $this->Mainmodel->gettablerow("tbl_homeht_service", array("id" => $id));
		$this->load->view('superadmin/homeht_serviceedit', $data);
	}

	public function securityinfo()
	{
		if ($this->input->post()) {
			$data = array("securityinfo" => $this->input->post('securityinfo', TRUE));
			$rw = $this->Mainmodel->updatedata("tbl_about", array("id" => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'securityinfo');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'securityinfo');
			}
		}
		$data['getrow'] = $this->Mainmodel->gettablerow("tbl_about", array("id" => 1));
		$this->load->view('superadmin/securityinfo', $data);
	}

	function certificate_working()
	{
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {


				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/certificate/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));


				$data['image'] = $img;

			}
			$rw = $this->Mainmodel->adddata("certificate_working", $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record added successfully !!</p>');
				redirect(admin_url() . 'certificate_working');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'certificate_working');
			}
		} else {
			$data['results'] = $this->Mainmodel->getdata("certificate_working");
			$this->load->view('superadmin/certificate_working', $data);
		}


	}


	public function certificate_edit()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		if ($this->input->post()) {
			$data = array(
				"title" => $this->input->post('title', TRUE),
				"content" => $this->input->post('content', TRUE),
			);
			if (!empty($_FILES['image']['tmp_name'])) {

				$img = $this->fileuplod('image', array('upload_path' => './allimgs/home_images/certificate/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));


				$data['image'] = $img;

			}
			$rw = $this->Mainmodel->updatedata("certificate_working", array("id" => $id), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'certificate_working');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'certificate_working');
			}
		}
		$data['gettestrow'] = $this->Mainmodel->gettablerow("certificate_working", array("id" => $id));
		$this->load->view('superadmin/certificate_edit', $data);
	}

	public function deletecerti()
	{
		$get = $this->input->get('id');
		$id = base64_decode($get);
		$rd = $this->Mainmodel->gettablerow("certificate_working", array("id" => $id));
		unlink('./allimgs/home_images/certificate/' . $rd->image);
		$result = $this->Mainmodel->deleterrow("certificate_working", "id", $id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . 'certificate_working');

		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . 'certificate_working');
		}
	}




function certificate_contact_list($offset = 0)
{
	if ($this->session->userdata('superid')) {

		if (!empty($this->input->post('search_name'))) {
			$this->session->set_userdata('search_name', $this->input->post('search_name'));
		} else if (!$this->input->post('search_name')) {
			$this->session->set_userdata('search_name', '');
		}

		if (!empty($this->input->post('search_mobile'))) {
			$this->session->set_userdata('search_mobile', $this->input->post('search_mobile'));
		} else if (!$this->input->post('search_mobile')) {
			$this->session->set_userdata('search_mobile', '');
		}

		if (!empty($this->input->post('search_verify_status'))) {
			$this->session->set_userdata('search_verify_status', $this->input->post('search_verify_status'));
		} else if (!$this->input->post('search_verify_status')) {
			$this->session->set_userdata('search_verify_status', '');
		}

		if (!empty($this->input->post('search_city_id'))) {
			$this->session->set_userdata('search_city_id', $this->input->post('search_city_id'));
		} else if (!$this->input->post('search_city_id')) {
			$this->session->set_userdata('search_city_id', '');
		}

		// Get total count
		$count = $this->mainmodel->getCertificateContactList('', '', true);

		$config['base_url'] = admin_url() . "certificate_contact_list/";
		$config['per_page'] = 10;
		$config['total_rows'] = $count;

		$start = $offset + 1;
		$end = ($offset + $config['per_page'] > $count) ? $count : $offset + $config['per_page'];

		$data['counting'] = $start;
		$data['result_count'] = "Showing " . $start . " - " . $end . " of " . $count . " Records";

		// Pagination styling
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

		$data['results'] = $this->mainmodel->getCertificateContactList($config['per_page'], $offset, false);

		$this->load->view('superadmin/certificate_contact', $data);
	} else {
		redirect('admin');
	}
}

	public function amountmaster()
	{
		if ($this->input->post()) {
			$data = array(
				"amount" => $this->input->post('amount', TRUE),
			);
			$rw = $this->Mainmodel->updatedata("tbl_amount", array("id" => 1), $data);
			if ($rw) {
				$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record Updated successfully !!</p>');
				redirect(admin_url() . 'amountmaster/');
			} else {
				$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not update !!</p>');
				redirect(admin_url() . 'amountmaster/');
			}

		}
		$data['gettestrow'] = $this->Mainmodel->gettablerow("tbl_amount", array("id" => 1));
		$this->load->view('superadmin/amountmaster', $data);

	}

	function sendsms()
	{
		$otp = 1234;
		$message = "Dear " . $_GET['name'] . " , " . $otp . " is the OTP for your mobile verification on Insignia . Please keep this confidential.";
		$send_sms = $this->main_lib->send_sms($_GET['mobile'], $message, '1207161539652952464');
		$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">SMS Send Successfully !!</p>');
		redirect(admin_url('certificate_contact_list'));

	}
	public function send_mail()
	{
		$this->load->library('PHPMailer_Lib');
		$result = $this->phpmailer_lib->sendmailfun($_GET['name'], $_GET['email']);
		redirect(admin_url('certificate_contact_list'));
	}

	public function certificate_contact_listview()
	{
		$push_condition = [];
		$data['results'] = $this->Mainmodel->gettablerow('certificate_contact', array('id' => $_GET['id']));

		$selected_khasra = trim($data['results']->khasra_no);
		$selected_plot = trim($data['results']->plot_no);
		$condition = array(
			'plot_no' => trim($data['results']->plot_no),
			'khasra_no' => trim($data['results']->khasra_no),
			'name' => trim($data['results']->name),
			'colony_name' => trim($data['results']->colony_name),
			'town' => trim($data['results']->town),
			'address' => trim($data['results']->address),
			'district' => trim($data['results']->district),
		);
		array_push($push_condition, $condition);

		$data['publicdata'] = $this->Mainmodel->certificatedatapulic($push_condition);
		$data['rera'] = $this->Mainmodel->certificatedatarera($push_condition);
		$data['courtcase'] = $this->Mainmodel->certificatedatacourtcase($push_condition);
		$data['tncp'] = $this->Mainmodel->certificatedatatncp($push_condition);
		$data['auction'] = $this->Mainmodel->certificatedataauction($push_condition);
		$this->load->view('superadmin/certificate_contact_listview', $data);
	}
	function formatlayoput()
	{
		$certidetail = $this->Mainmodel->gettablerow('certificate_contact', array('id' => $_GET['id']));
		$url = base_url("certificate/" . base64_encode($_GET['id']));


	    $msg = 'Dear ' . $certidetail->uname . ', Thanks for choosing Proclee.com. Your Proclee Property Verification Report is ready to download. Kindly Download Report or visit https://www.proclee.com/certificate/?' . base64_encode($_GET['id']) . ' In case of any queries or feedback, kindly visit https://www.proclee.com/feedback-form';

		$send_sms = $this->main_lib->send_sms($certidetail->mobile, $msg, '1707174607911964917');


		$subject = 'Proclee Property Verification Report';
	
	    $message = 'Dear ' . $certidetail->uname . ', Thanks for choosing Proclee.com. Your Proclee Property Verification Report is ready to download. Kindly Download Report or visit https://www.proclee.com/certificate/' . base64_encode($_GET['id']) . ' In case of any queries or feedback, kindly visit https://www.proclee.com/feedback-form';
        

		$AailArray = array(
			"toid" => $certidetail->email,
			"name" => $certidetail->uname,
			"subject" => $subject,
			"message" => $message
		);


		$to = $certidetail->email; //change receiver address  
		$subject = $subject;
		$message = $message;
		$header = "From:proclee@proclee.com \r\n";
		$header .= "MIME-Version: 1.0 \r\n";
		$header .= "Content-type: text/html;charset=UTF-8 \r\n";

		$result = mail($to, $subject, $message, $header);
		// $this->load->library('PHPMailer_Lib');
		// $this->phpmailer_lib->sendmailfun($AailArray);


		//  $result = $this->phpmailer_lib->sendmailfun($certidetail->uname,$certidetail->email);
		$update_status = $this->Mainmodel->updatedata('certificate_contact', array('id' => $_GET['id']), array('certificate_status' => 1));
		$this->session->set_flashdata('propertyvrsentmsg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Proclee Property Verification Report is Generated Successfully & Has been sent on your Mobile No. and Email!</p>');
		redirect(admin_url('certificate_contact_list'));
	}

public function certlod($id)
{
    $id = base64_decode($id);
    $data = [
        'notice_report' => [],
        'certidetail' => $this->Mainmodel->gettablerow('certificate_contact', ['id' => $id])
    ];

    // Validate certificate ID here
    if (empty($data['certidetail'])) {
        show_error('Invalid certificate ID.', 404);
    }

    // Use is_no_data from certificate_contact table
    $is_no_data = !empty($data['certidetail']->is_no_data) && $data['certidetail']->is_no_data == 1;

    if (!$is_no_data) {
        // Standard certificate logic
        $condition = [];
        $merge_condition = []; // Additional condition for merging records
        
        if (!empty($data['certidetail']->sel_plot_no)) {
            $condition['plot_no'] = trim($data['certidetail']->sel_plot_no);
            $merge_condition['plot_no'] = trim($data['certidetail']->sel_plot_no);
            $data['selected_plot'] = trim($data['certidetail']->sel_plot_no);
        } else {
            $data['selected_plot'] = '';
        }
        if (!empty($data['certidetail']->sel_khasra_no)) {
            $condition['khasra_no'] = trim($data['certidetail']->sel_khasra_no);
            $merge_condition['khasra_no'] = trim($data['certidetail']->sel_khasra_no);
        }
        if (!empty($data['certidetail']->sel_colony_name)) {
            $condition['colony_name'] = trim($data['certidetail']->sel_colony_name);
            // For merge condition, we'll handle colony separately
        }
        if (!empty($data['certidetail']->sel_town)) {
            $condition['town'] = trim($data['certidetail']->sel_town);
            $merge_condition['town'] = trim($data['certidetail']->sel_town);
        }
        if (!empty($data['certidetail']->sel_city_id)) {
            $condition['city_id'] = trim($data['certidetail']->sel_city_id);
            $merge_condition['city_id'] = trim($data['certidetail']->sel_city_id);
        }

        // Log conditions for debugging
        log_message('debug', 'Certificate conditions: ' . print_r($condition, true));

        // Function to merge data with colony condition
        $merge_data_with_colony = function($table_name, $method_name = 'certificate_format_data') use ($condition, $merge_condition, $data) {
            $primary_data = [];
            $merged_data = [];
            
            // Get primary data with original condition
            if ($method_name == 'certificate_format_data') {
                $primary_data = $this->Mainmodel->certificate_format_data($condition, $table_name) ?? [];
            } elseif ($method_name == 'certificate_format_data_tncp') {
                $primary_data = $this->Mainmodel->certificate_format_data_tncp($condition, $table_name) ?? [];
            } elseif ($method_name == 'certificate_format_data_rera') {
                $primary_data = $this->Mainmodel->certificate_format_data_rera($condition, $table_name) ?? [];
            }
            
            // Check if we need to merge with "Not mentioned" colony data
            if (!empty($data['certidetail']->sel_colony_name) && 
                trim($data['certidetail']->sel_colony_name) !== 'Not mentioned') {
                
                // Create merge condition with "Not mentioned" colony
                $merge_condition_with_colony = $merge_condition;
                $merge_condition_with_colony['colony_name'] = 'Not mentioned';
                
                // Get data with "Not mentioned" colony
                if ($method_name == 'certificate_format_data') {
                    $merge_data = $this->Mainmodel->certificate_format_data($merge_condition_with_colony, $table_name) ?? [];
                } elseif ($method_name == 'certificate_format_data_tncp') {
                    $merge_data = $this->Mainmodel->certificate_format_data_tncp($merge_condition_with_colony, $table_name) ?? [];
                } elseif ($method_name == 'certificate_format_data_rera') {
                    $merge_data = $this->Mainmodel->certificate_format_data_rera($merge_condition_with_colony, $table_name) ?? [];
                }
                
                // Merge the data arrays
                $merged_data = array_merge($primary_data, $merge_data);
            } else {
                $merged_data = $primary_data;
            }
            
            return $merged_data;
        };

        // Function to merge notice data with colony condition
        $merge_notice_with_colony = function($table_name, $notice_type) use ($condition, $merge_condition, $data) {
            $primary_data = [];
            $merged_data = [];
            
            // Get primary data with original condition
            $primary_data = $this->Mainmodel->certificate_format_notice($condition, $table_name, $notice_type) ?? [];
            
            // Check if we need to merge with "Not mentioned" colony data
            if (!empty($data['certidetail']->sel_colony_name) && 
                trim($data['certidetail']->sel_colony_name) !== 'Not mentioned') {
                
                // Create merge condition with "Not mentioned" colony
                $merge_condition_with_colony = $merge_condition;
                $merge_condition_with_colony['colony_name'] = 'Not mentioned';
                
                // Get data with "Not mentioned" colony
                $merge_data = $this->Mainmodel->certificate_format_notice($merge_condition_with_colony, $table_name, $notice_type) ?? [];
                
                // Merge the data arrays
                $merged_data = array_merge($primary_data, $merge_data);
            } else {
                $merged_data = $primary_data;
            }
            
            return $merged_data;
        };

        // Fetch data from various tables with merging logic
		$data['courtcase'] = $merge_data_with_colony('tbl_property_courtcase', 'certificate_format_data_c');
        //$data['courtcase'] = $merge_data_with_colony('tbl_property_courtcase', 'certificate_format_data');
        $data['eddata'] = $merge_data_with_colony('tbl_ed_list', 'certificate_format_data');
        $data['tncpdata'] = $merge_data_with_colony('tbl_tncp', 'certificate_format_data_tncp');
        $data['reradata'] = $merge_data_with_colony('tbl_rera', 'certificate_format_data_rera');
        $data['auctiondata'] = $merge_data_with_colony('tbl_auction_notice', 'certificate_format_data');

        // Log fetched data for debugging
        log_message('debug', 'Courtcase data: ' . print_r($data['courtcase'], true));
        log_message('debug', 'ED data: ' . print_r($data['eddata'], true));
        log_message('debug', 'TNCP data: ' . print_r($data['tncpdata'], true));
        log_message('debug', 'RERA data: ' . print_r($data['reradata'], true));
        log_message('debug', 'Auction data: ' . print_r($data['auctiondata'], true));

        // All types of public notices with merging logic
        $data['purchase_notice'] = $merge_notice_with_colony('tbl_public_notice', '58');
        $data['dispute_notice'] = $merge_notice_with_colony('tbl_public_notice', '25');
        $data['mortgage_notice'] = $merge_notice_with_colony('tbl_public_notice', '52');
        $data['possession_notice'] = $merge_notice_with_colony('tbl_public_notice', '53');
        $data['document_lost_notice'] = $merge_notice_with_colony('tbl_public_notice', '26');
        $data['forge_fake_notice'] = $merge_notice_with_colony('tbl_public_notice', '54');
        $data['power_attorney_notice'] = $merge_notice_with_colony('tbl_public_notice', '56');
        $data['court_notice'] = $merge_notice_with_colony('tbl_public_notice', '57');
        $data['nomination_notice'] = $merge_notice_with_colony('tbl_public_notice', '100');
        $data['other_notice'] = $merge_notice_with_colony('tbl_public_notice', '59');

        // Check if any notices exist
        $data['notice_display_yesno'] = !empty($data['purchase_notice']) || !empty($data['dispute_notice']) || 
                                       !empty($data['document_lost_notice']) || !empty($data['mortgage_notice']) || 
                                       !empty($data['possession_notice']) || !empty($data['forge_fake_notice']) || 
                                       !empty($data['power_attorney_notice']) || !empty($data['court_notice']) || 
                                       !empty($data['nomination_notice']) || !empty($data['other_notice']) ? 1 : 0;

        // Build notice display string
        $notice_display = '';
        $notice_display .= !empty($data['purchase_notice']) ? 'Property Purchase Notice, ' : '';
        $notice_display .= !empty($data['dispute_notice']) ? 'Property Dispute Notice, ' : '';
        $notice_display .= !empty($data['document_lost_notice']) ? 'Document Lost and Found, ' : '';
        $notice_display .= !empty($data['mortgage_notice']) ? 'Property Mortgage Notice, ' : '';
        $notice_display .= !empty($data['possession_notice']) ? 'Possession Notice, ' : '';
        $notice_display .= !empty($data['forge_fake_notice']) ? 'Forge and Fake Document, ' : '';
        $notice_display .= !empty($data['power_attorney_notice']) ? 'Power of Attorney Notice, ' : '';
        $notice_display .= !empty($data['court_notice']) ? 'Court Notice, ' : '';
        $notice_display .= !empty($data['nomination_notice']) ? 'Nomination Notice, ' : '';
        $notice_display .= !empty($data['other_notice']) ? 'Other Notice, ' : '';
        $data['notice_display'] = !empty($notice_display) ? rtrim($notice_display, ', ') : '';

        // Merge notice reports
        $data['notice_report'] = array_merge(
            $data['purchase_notice'] ?? [],
            $data['dispute_notice'] ?? [],
            $data['mortgage_notice'] ?? [],
            $data['possession_notice'] ?? [],
            $data['document_lost_notice'] ?? [],
            $data['forge_fake_notice'] ?? [],
            $data['power_attorney_notice'] ?? [],
            $data['court_notice'] ?? [],
            $data['nomination_notice'] ?? [],
            $data['other_notice'] ?? []
        );

        $this->load->view('superadmin/formate', $data);
    } else {
        // Clear certificate logic
        $this->load->view('superadmin/clear_formate', ['certidetail' => $data['certidetail']]);
    }
}
	
function certificatedownload($id=null)
	{
	    $getData = $this->input->get();

		if (!empty($getData)) {
			$key = array_key_first($getData); // Gets "MTU"
			$id = $key;
		}
		
		$info_web = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));


		$logo = base_url() . "allimgs/home_images/banner/" . $info_web->logo;
		$this->load->library('pdf');
		$options = $this->pdf->option();
		$options->set('isRemoteEnabled', true);
		$dompdf = $this->pdf->load($options);
		$html = file_get_contents(admin_url('certlod/' . $id));
		//echo $html;
		//exit;
		$dompdf->load_html($html);

		// (Optional) Setup the paper size and orientation 
		$dompdf->setPaper('A4', 'portrait');

		// Render the HTML as PDF 
		$dompdf->render();

		// Instantiate canvas instance 
		$canvas = $dompdf->getCanvas();
		$fontMetrics = $this->pdf->font_amt($canvas, $options);
		// Get height and width of page 
		$w = $canvas->get_width();
		$h = $canvas->get_height();

		// Get font family file 
		$font = $fontMetrics->getFont('times');

		// Specify watermark text 
		// $text = "Proclee";
		$imageURL = $logo;
		$imgWidth = 300;
		$imgHeight = 300;

		// Get height and width of text 
		// $txtHeight = $fontMetrics->getFontHeight($font, 200); 
		// $textWidth = $fontMetrics->getTextWidth($text, $font, 200); 

		// Set text opacity 

		$canvas->set_opacity(.1);

		// Specify horizontal and vertical position 
		// $x = (($w-$textWidth)/2); 
		// $y = (($h-$txtHeight)/2);
		$x = (($w - $imgWidth) / 2);
		$y = (($h - $imgHeight) / 2);

		$canvas->image($imageURL, $x, $y, $imgWidth, $imgHeight);
		// $canvas->text($x+50, $y+150, $text, $font, 250,$color = '#0089ff21', $word_space = 0.0, $char_space = 0.0, $angle = -45); 
		ob_end_clean();

		// Output the generated PDF (1 = download and 0 = preview) 
		// var_dump($html); die();
		$dompdf->stream('document.pdf', array("Attachment" => 0));


	}
	function statusedit()
	{
		if ($this->input->post()) {
			$post = $this->input->post();
			$data = array(
				'publicnotice' => $post['publicnotice'],
				'property_dispute' => $post['publicnotice_dispute'],
				'rera' => $post['rera'],
				'courtcase' => $post['courtcase'],
				'tncp' => $post['tncp'],
				'auction' => $post['auction']
			);
			$this->Mainmodel->updatedata('certificate_contact', array('id' => $post['useid']), $data);
			redirect($post['backurl']);
		}
	}

	function user_profile()
	{
		$data['user_profile'] = $this->Mainmodel->getdata("tbl_user", '', 'desc', 'id');
		$this->load->view('superadmin/user_profile', $data);
	}
public function user_logs()
{
    // Use correct column
    $this->db->order_by('log_date_time', 'DESC');
    $query = $this->db->get('tbl_user_logs');

    if ($query) {
        $data['user_logs'] = $query->result();
    } else {
        // Query failed — log and show error
        $db_error = $this->db->error();
        log_message('error', 'Database error in user_logs(): ' . $db_error['message']);
        show_error('A database error occurred: ' . $db_error['message'], 500);
        return; // stop further execution
    }

    $this->load->view('superadmin/user_logs', $data);
}

	function tncp_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 1), 'desc', 'id');
		$this->load->view('superadmin/tncp_update_record', $data);
	}

	function rera_approved_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 2), 'desc', 'id');
		$this->load->view('superadmin/rera_approved_update_record', $data);
	}

	function rera_litigation_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 3), 'desc', 'id');
		$this->load->view('superadmin/rera_litigation_update_record', $data);
	}

	
	function auction_notice_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 4), 'desc', 'id');
		$this->load->view('superadmin/auction_notice_update_record', $data);
	}

	function loan_consultant_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 5), 'desc', 'id');
		$this->load->view('superadmin/loan_consultant_update_record', $data);
	}
	function realestate_consultant_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 6), 'desc', 'id');
		$this->load->view('superadmin/realestate_consultant_update_record', $data);
	}
	function public_notice_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 7), 'desc', 'id');
		$this->load->view('superadmin/public_notice_update_record', $data);
	}
	

	function property_court_cases_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 8), 'desc', 'id');
		$this->load->view('superadmin/property_court_cases_update_record', $data);
	}

	function property_verification_update_record()
	{
		$data['fetch'] = $this->Mainmodel->getdata("tbl_legal_service_updation", array('type_page' => 9), 'desc', 'id');
		$this->load->view('superadmin/property_verification_update_record', $data);
	}

	public function table_delete_record()
	{
		$get_id = $this->input->get('id');
		$get_table = $this->input->get('table');
		$get_url = $this->input->get('url');

		// Decode the ID if necessary
		$decoded_id = base64_decode($get_id);
		$result = $this->Mainmodel->deleterrow($get_table, "id", $decoded_id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully !!</p>');
			redirect(admin_url() . $get_url);
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete !!</p>');
			redirect(admin_url() . $get_url);
		}
	}

	

	function advocate_enquiry()
	{
		$data['advocate_enquiry'] = $this->Mainmodel->getdata("tbl_dwnload_list", array('enquiry_for' => 'advocate'), 'desc', 'id');
		$this->load->view('superadmin/enquiry_detail', $data);
	}
	function act_laws_enquiry()
	{
		$data['advocate_enquiry'] = $this->Mainmodel->getdata("tbl_dwnload_list", array('enquiry_for' => 'acts_n_laws'), 'desc', 'id');
		$this->load->view('superadmin/act_n_laws_detail', $data);
	}

	function proclee_enquiry()
	{
		$data['advocate_enquiry'] = $this->Mainmodel->getdata("tbl_dwnload_list", array('enquiry_for' => 'contact_proclee_from_legal_advocat'), 'desc', 'id');
		$this->load->view('superadmin/advocate_detail', $data);
	}

	function legal_enquiry()
	{
		$data['legal_enquiry'] = $this->Mainmodel->getdata("tbl_dwnload_list", array('enquiry_for' => 'legal_formate'), 'desc', 'id');
		$this->load->view('superadmin/legal_enquiry_details', $data);
	}
public function import_csv_raw()
{
    $this->load->model('mainmodel');

    if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
        $this->session->set_flashdata('message', 'No file uploaded');
        redirect('admin/auction/auction/');
        return;
    }

    $file = $_FILES['csv_file']['tmp_name'];
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!$lines) {
        $this->session->set_flashdata('message', 'Empty or invalid file');
        redirect('/admin/auction/auction/');
        return;
    }

    // Parse header
    $header = str_getcsv(array_shift($lines));
    $inserted = 0;
    $errors = [];

    foreach ($lines as $i => $line) {
        // Handle potential embedded newlines
        $row = str_getcsv($line);

        if (count($row) !== count($header)) {
            $errors[] = "Row " . ($i + 2);
            continue;
        }

        $data = array_combine($header, $row);

        // Optional: Format numeric and date fields
        $data['reserved_auction_amt'] = str_replace(',', '', $data['reserved_auction_amt']);
        $data['emd_amt']              = str_replace(',', '', $data['emd_amt']);
        $data['increase_slab']       = str_replace(',', '', $data['increase_slab']);

        $data['date_of_notice']      = $this->formatDate($data['date_of_notice']);
        $data['finaldate_auction']   = $this->formatDate($data['finaldate_auction']);
        $data['insertdatetime']      = $this->formatDateTime($data['insertdatetime']);
        $data['updatedatetime']      = $this->formatDateTime($data['updatedatetime']);

        $this->mainmodel->insert_notice($data);
        $inserted++;
    }

    $msg = "Inserted: $inserted";
    if (!empty($errors)) {
        $msg .= ". Errors in: " . implode(', ', $errors);
    }

    $this->session->set_flashdata('message', $msg);
    redirect('/admin/auction/auction/');
}

public function import_csv()
{
    $this->load->model('mainmodel');

    if (!empty($_FILES['csv_file']['tmp_name'])) {

        $csvFile = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $header = fgetcsv($csvFile); // skip header

        $rowNum = 1;
        $errorRows = [];

        while (($row = fgetcsv($csvFile, 10000, ",")) !== FALSE) {
            $rowNum++;

            if (count($row) < 34) {
                $errorRows[] = $rowNum;
                continue;
            }

			  // === Generate Auction Number Consistently ===
            $maxAuctionNo = $this->db->select_max('auction_no')->get('tbl_auction_notice')->row()->auction_no;
            $newAuctionNo = (!empty($maxAuctionNo) && $maxAuctionNo >= 100001)
                            ? $maxAuctionNo + 1
                            : 100001;

            $data = [
				 'auction_no'           => $newAuctionNo,
                'name'                 => trim($row[0]),
                'address'              => trim($row[1]),
                'news_id'              => (int)$row[2],
                'state_id'             => (int)$row[3],
                'city_id'              => (int)$row[4],
                'date_of_notice'       => $this->formatDate($row[5]),
                'date_of_inspection'   => !empty($row[6]) ? $this->formatDate($row[6]) : null,
                'date_of_bid'          => !empty($row[7]) ? $this->formatDate($row[7]) : null,
                'boundary_of_notice'   => trim($row[8]),
                'reserved_auction_amt' => str_replace(',', '', $row[9]),
                'emd_amt'              => str_replace(',', '', $row[10]),
                'increase_slab'        => str_replace(',', '', $row[11]),
                'location_of_property' => trim($row[12]),
                'bank_name'            => trim($row[13]),
                'bank_acc'             => trim($row[14]),
                'bank_email'           => trim($row[15]),
                'bank_possession'      => trim($row[16]),
                'bank_address'         => trim($row[17]),
                'pn_img'               => trim($row[18]),
                'full_img'             => trim($row[19]),
                'finaldate_auction'    => $this->formatDate($row[20]),
                'delete_status'        => (int)$row[21],
                'pn_status'            => (int)$row[22],
                'insertdatetime'       => $this->formatDateTime($row[23]),
                'updatedatetime'       => $this->formatDateTime($row[24]),
                'plot_no'              => trim($row[25]),
                'khasra_no'            => trim($row[26]),
                'colony_name'          => trim($row[27]),
                'tehsil'               => trim($row[28]),
                'district'             => trim($row[29]),
                'town'                 => trim($row[30]),
                'type_of_property'     => trim($row[31]),
                'path'                 => trim($row[32]),
                'link'                 => trim($row[33]),
            ];

            $this->mainmodel->insert_notice($data);
        }

        fclose($csvFile);

        $this->session->set_flashdata('message',
            !empty($errorRows) ? 'Imported with some errors at rows: ' . implode(', ', $errorRows)
                               : 'CSV imported successfully!'
        );
    } else {
        $this->session->set_flashdata('message', 'Please upload a valid CSV file.');
    }

    redirect('/admin/auction/auction/');
}



private function formatDate($value)
{
    $ts = strtotime(trim($value));
    return $ts ? date('Y-m-d', $ts) : '1970-01-01';
}

private function formatDateTime($value)
{
    $ts = strtotime(trim($value));
    return $ts ? date('Y-m-d H:i:s', $ts) : '1970-01-01 05:30:00';
}

public function certificates() {
        $data['requests'] = $this->Mainmodel->get_certificate_requests();
        $this->load->view('superadmin/header');
        $this->load->view('superadmin/admin_certificate_list', $data);
        $this->load->view('superadmin/footer');
    }

    public function certificate_details($id) {
        log_message('debug', 'Accessing certificate_details with ID: ' . $id);
        $data['request'] = $this->Mainmodel->get_certificate_request_by_id($id);
        log_message('debug', 'Request Data: ' . print_r($data['request'], true));
        if (!$data['request']) {
            log_message('error', 'No record found for ID: ' . $id);
            show_404();
        }
        $this->load->view('superadmin/header');
        $this->load->view('superadmin/admin_certificate_details', $data);
        $this->load->view('superadmin/footer');
    }
	 public function refund_payment()
    {
        // Check AJAX and POST method
        if (!$this->input->is_ajax_request() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            show_error('Invalid request method', 405);
            return;
        }

        $postData = json_decode(file_get_contents('php://input'), true);
        $payment_id = isset($postData['payment_id']) ? $postData['payment_id'] : null;
        $request_id = isset($postData['request_id']) ? $postData['request_id'] : null;

        if (empty($payment_id) || empty($request_id)) {
            echo json_encode(['success' => false, 'message' => 'Payment ID or Request ID missing']);
            return;
        }

        // Load your Razorpay keys securely, e.g. from config
        $keyId = 'rzp_live_80I63L2zqN9ZXw';
        $keySecret = 'J1vSZKJ0oc7Vb383Dz953yy6';

        try {
            $api = new Api($keyId,$keySecret);

            // Fetch payment object
            $payment = $api->payment->fetch($payment_id);

            // Create refund request
            $refund = $payment->refund();

            // Save refund ID and status to DB
            $update_data = [
    'refund_id'     => $refund->id,
    'refund_status' => 'refunded',
    'refunded_at'   => date('Y-m-d H:i:s')
];

$this->db->where('id', $request_id);
$this->db->update('certificate_requests', $update_data);

if ($this->db->affected_rows() > 0) {
    echo json_encode(['success' => true, 'message' => 'Refund successful']);
} else {
    echo json_encode(['success' => false, 'message' => 'Refund processed, but DB not updated.']);
}
            echo json_encode(['success' => true, 'message' => 'Refund successful']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
public function search_logs()
{
    $data['search_logs'] = $this->Mainmodel->getdata("tbl_search_thing", '', 'desc', 'id');
    $this->load->view('superadmin/search_logs', $data);
}

public function certificate_logs()
{
    $data['certificate_logs'] = $this->Mainmodel->getdatah("user_certificates", '', 'desc', 'id');
    $this->load->view('superadmin/certificate_logs', $data);
}
public function litigation_list($offset = 0)
{
    $this->load->library('pagination');

    // 🔷 Collect filters from GET
    $filters = [
        'project' => $this->input->get('project'),
        'khasra' => $this->input->get('khasra'),
        'address' => $this->input->get('address'),
        'city' => $this->input->get('city'),
        'colony' => $this->input->get('colony'),
    ];

    // remove empty filters
    $filters = array_filter($filters);

    // 🔷 Count total results with filters
    $this->db->from("tbl_rera_litigation");
    if (!empty($filters['project'])) $this->db->like('project_name', $filters['project']);
    if (!empty($filters['khasra'])) $this->db->like('khasra_no', $filters['khasra']);
    if (!empty($filters['address'])) $this->db->like('address', $filters['address']);
    if (!empty($filters['city'])) $this->db->like('city_id', $filters['city']);
    if (!empty($filters['colony'])) $this->db->like('colony_name', $filters['colony']);

    $count = $this->db->count_all_results();

    // 🔷 Pagination config
    $config['base_url'] = admin_url() . "litigation_list/";
    $config['per_page'] = 10;
    $config['total_rows'] = $count;

    // preserve query params in pagination links
    if (!empty($_GET)) {
        $config['suffix'] = '?' . http_build_query($_GET, '', "&");
        $config['first_url'] = $config['base_url'] . '?' . http_build_query($_GET);
    }

    $start = $offset + 1;
    $end = ($offset + $config['per_page'] > $count) ? $count : $offset + $config['per_page'];

    $data['counting'] = $start;
    $data['result_count'] = "Showing " . $start . " - " . $end . " of " . $count . " Records";

    $config['full_tag_open'] = '<ul class="pagination">';
$config['full_tag_close'] = '</ul>';

$config['num_tag_open'] = '<li class="page-item">';
$config['num_tag_close'] = '</li>';

$config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
$config['cur_tag_close'] = '</a></li>';

$config['next_link'] = 'Next';
$config['prev_link'] = 'Previous';

$config['next_tag_open'] = '<li class="page-item">';
$config['next_tag_close'] = '</li>';

$config['prev_tag_open'] = '<li class="page-item">';
$config['prev_tag_close'] = '</li>';

$config['first_tag_open'] = '<li class="page-item">';
$config['first_tag_close'] = '</li>';

$config['last_tag_open'] = '<li class="page-item">';
$config['last_tag_close'] = '</li>';

$config['attributes'] = ['class' => 'page-link']; // applies to <a>

    $this->pagination->initialize($config);

    // 🔷 Fetch paginated results
    $data['results'] = $this->get_litigation_data($filters, $config['per_page'], $offset);

    $this->load->view('superadmin/litigation/list', $data);
}

private function get_litigation_data($filters = [], $limit = 10, $offset = 0)
{
    $this->db->select('l.*, s.st_name AS state_name, c.name AS city_name');
    $this->db->from('tbl_rera_litigation l');
    $this->db->join('tbl_state s', 'l.state_id = s.st_id', 'left');
    $this->db->join('tbl_city c', 'l.city_id = c.cid', 'left');

    if (!empty($filters['project'])) $this->db->like('l.project_name', $filters['project']);
    if (!empty($filters['khasra'])) $this->db->like('l.khasra_no', $filters['khasra']);
    if (!empty($filters['address'])) $this->db->like('l.address', $filters['address']);
    if (!empty($filters['city'])) $this->db->like('c.name', $filters['city']);
    if (!empty($filters['colony'])) $this->db->like('l.colony_name', $filters['colony']);

    $this->db->order_by('l.id', 'DESC');
    $this->db->limit($limit, $offset);

    $query = $this->db->get();

    return $query->result();
}




// Add Litigation Record
public function litigation_add()
{
    $data = [];
    $data['states'] = $this->Mainmodel->getmytable("tbl_state");
    $data['cities'] = $this->Mainmodel->getmytable("tbl_city");
    if ($this->input->post()) {
        $insert = [
            'project_name'     => $this->input->post('project_name', TRUE),
            'address'          => $this->input->post('address', TRUE),
            'colony_name'      => $this->input->post('colony_name', TRUE),
            'khasra_no'        => $this->input->post('khasra_no', TRUE),
            'town'             => $this->input->post('town', TRUE),
            'tehsil'           => $this->input->post('tehsil', TRUE),
            'district'         => $this->input->post('district', TRUE),
            'state_id'         => $this->input->post('state_id'),
            'city_id'          => $this->input->post('city_id'),
            'last_update_date' => $this->input->post('last_update_date'),
            'rera_ref_no'      => $this->input->post('rera_ref_no', TRUE),
            'rera_id'          => $this->input->post('rera_id', TRUE),
            'promoter_name'    => $this->input->post('promoter_name', TRUE),
            'pn_status'        => $this->input->post('pn_status'),
            'add_date'         => $this->input->post('add_date'),
            'delete_status'    => $this->input->post('delete_status'),
            'path'             => $this->input->post('path'),
        ];
        if (!empty($_FILES['pn_img']['name'])) {
            $img = $this->fileuplod('pn_img', [
                'upload_path' => './allimgs/legalServices/rera_litigation/',
                'allowed_types' => 'gif|jpg|png|jpeg|pdf',
                'max_size' => '50000'
            ]);
            $insert['pn_img'] = $img;
        }
        $rw = $this->Mainmodel->adddata("tbl_rera_litigation", $insert);
        if ($rw) {
            $this->session->set_flashdata('msg', '<p style="color: green;">Record added successfully !!</p>');
            redirect(admin_url('litigation_list'));
        } else {
            $this->session->set_flashdata('msg', '<p style="color: red;">Record did not add !!</p>');
        }
    }
    $this->load->view('superadmin/litigation/add', $data);
}

// Edit Litigation Record
public function litigation_edit()
{
    $get = $this->input->get('id');
    $id = base64_decode($get);
    $data['states'] = $this->Mainmodel->getmytable("tbl_state");
    $data['cities'] = $this->Mainmodel->getmytable("tbl_city");
    $data['row'] = $this->Mainmodel->gettablerow("tbl_rera_litigation", array("id" => $id));
    if ($this->input->post()) {
        $update = [
            'project_name'     => $this->input->post('project_name', TRUE),
            'address'          => $this->input->post('address', TRUE),
            'colony_name'      => $this->input->post('colony_name', TRUE),
            'khasra_no'        => $this->input->post('khasra_no', TRUE),
            'town'             => $this->input->post('town', TRUE),
            'tehsil'           => $this->input->post('tehsil', TRUE),
            'district'         => $this->input->post('district', TRUE),
            'state_id'         => $this->input->post('state_id'),
            'city_id'          => $this->input->post('city_id'),
            'last_update_date' => $this->input->post('last_update_date'),
            'rera_ref_no'      => $this->input->post('rera_ref_no', TRUE),
            'rera_id'          => $this->input->post('rera_id', TRUE),
            'promoter_name'    => $this->input->post('promoter_name', TRUE),
            'pn_status'        => $this->input->post('pn_status'),
            'add_date'         => $this->input->post('add_date'),
            'delete_status'    => $this->input->post('delete_status'),
            'path'             => $this->input->post('path'),
        ];
        if (!empty($_FILES['pn_img']['name'])) {
            $img = $this->fileuplod('pn_img', [
                'upload_path' => './allimgs/legalServices/rera_litigation/',
                'allowed_types' => 'gif|jpg|png|jpeg|pdf',
                'max_size' => '50000'
            ]);
            $update['pn_img'] = $img;
        }
        $rw = $this->Mainmodel->updatedata("tbl_rera_litigation", array("id" => $id), $update);
        if ($rw) {
            $this->session->set_flashdata('msg', '<p style="color: green;">Record Updated successfully !!</p>');
            redirect(admin_url('litigation_list'));
        } else {
            $this->session->set_flashdata('msg', '<p style="color: red;">Record did not update !!</p>');
        }
    }
    $this->load->view('superadmin/litigation/edit', $data);
}

// Delete Litigation Record
public function litigation_delete()
{
    $get = $this->input->get('id');
    $id = base64_decode($get);
    $row = $this->Mainmodel->gettablerow("tbl_rera_litigation", array("id" => $id));
    if (!empty($row->pn_img)) {
        @unlink('/allimgs/legalServices/rera_litigation/' . $row->pn_img);
    }
    $result = $this->Mainmodel->deleterrow("tbl_rera_litigation", "id", $id);
    if ($result) {
        $this->session->set_flashdata('msg', '<p style="color: green;">Record deleted successfully !!</p>');
    } else {
        $this->session->set_flashdata('msg', '<p style="color: red;">Record did not delete !!</p>');
    }
    redirect(admin_url('litigation_list'));
}

// Import Litigation Records from CSV
public function litigation_import()
{
    if (!empty($_FILES['csv_file']['tmp_name'])) {
        $file = $_FILES['csv_file']['tmp_name'];

        if (!is_uploaded_file($file)) {
            show_error('File upload failed.');
            return;
        }

        $csv = fopen($file, 'r');
        if (!$csv) {
            show_error('Unable to open CSV file.');
            return;
        }

        $header = fgetcsv($csv);
        if (!$header) {
            show_error('CSV file is empty or invalid.');
            return;
        }

        $this->load->model('mainmodel');
        $inserted = 0;
        $errors = [];
        $rowNum = 2;

        while (($row = fgetcsv($csv, 10000, ",")) !== false) {
            if (count($row) != count($header)) {
                $errors[] = "Row {$rowNum}: Column count mismatch.";
                $rowNum++;
                continue;
            }

            $data = array_combine($header, $row);
            unset($data['id']);

            $insert = [
                'project_name'       => trim($data['project_name'] ?? ''),
                'address'            => trim($data['address'] ?? ''),
                'colony_name'        => $data['colony_name'] ?? null,
                'khasra_no'          => $data['khasra_no'] ?? null,
                'town'               => $data['town'] ?? null,
                'tehsil'             => $data['tehsil'] ?? null,
                'district'           => trim($data['district'] ?? ''),
                'state_id'           => (int) ($data['state_id'] ?? 0),
                'city_id'            => (int) ($data['city_id'] ?? 0),
                'last_update_date'   => (!empty($data['last_update_date']) && strtotime($data['last_update_date']))
                                         ? date('Y-m-d', strtotime($data['last_update_date'])) : null,
                'rera_ref_no'        => trim($data['rera_ref_no'] ?? ''),
                'rera_id'            => trim($data['rera_id'] ?? ''),
                'pn_img'             => trim($data['pn_img'] ?? ''),
                'promoter_name'      => trim($data['promoter_name'] ?? ''),
                'pn_status'          => (in_array($data['pn_status'], ['1', '2'])) ? $data['pn_status'] : '1',
                'add_date'           => $data['add_date'] ?? null,
                'delete_status'      => (in_array($data['delete_status'], ['1', '2'])) ? $data['delete_status'] : '2',
                'path'               => trim($data['path'] ?? ''),
            ];

            if ($this->mainmodel->insert_litigation($insert)) {
                $inserted++;
            } else {
                $db_error = $this->db->error();
                $errors[] = "Row {$rowNum}: DB error: " . $db_error['message'];
            }

            $rowNum++;
        }

        fclose($csv);

        if (!empty($errors)) {
            $this->session->set_flashdata('msg', "Inserted: {$inserted}. Errors: <br>" . implode('<br>', $errors));
        } else {
            $this->session->set_flashdata('msg', "All rows imported successfully. Total: {$inserted}");
        }

        redirect(current_url());
    }

    $this->load->view('superadmin/litigation/import');
}
public function registration_list($offset = 0) {
        $this->load->library('pagination');

        // Collect filters from GET
        $filters = [
            'registration_no' => $this->input->get('registration_no'),
            'deed_type' => $this->input->get('deed_type'),
            'party_from' => $this->input->get('party_from'),
            'party_to' => $this->input->get('party_to'),
            'address' => $this->input->get('address'),
        ];

        // Remove empty filters
        $filters = array_filter($filters);

        // Count total results with filters
        $this->db->from("registration_details");
        if (!empty($filters['registration_no'])) $this->db->like('Registration_No', $filters['registration_no']);
        if (!empty($filters['deed_type'])) $this->db->like('Deed_Type', $filters['deed_type']);
        if (!empty($filters['party_from'])) $this->db->like('Party_From', $filters['party_from']);
        if (!empty($filters['party_to'])) $this->db->like('Party_To', $filters['party_to']);
        if (!empty($filters['address'])) $this->db->like('Address', $filters['address']);

        $count = $this->db->count_all_results();

        // Pagination config
        $config['base_url'] = admin_url() . "registration_list/";
        $config['per_page'] = 25;
        $config['total_rows'] = $count;

        // Preserve query params in pagination links
        if (!empty($_GET)) {
            $config['suffix'] = '?' . http_build_query($_GET, '', "&");
            $config['first_url'] = $config['base_url'] . '?' . http_build_query($_GET);
        }

        $start = $offset + 1;
        $end = ($offset + $config['per_page'] > $count) ? $count : $offset + $config['per_page'];

        $data['counting'] = $start;
        $data['result_count'] = "Showing " . $start . " - " . $end . " of " . $count . " Records";

        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Previous';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];

        $this->pagination->initialize($config);

        // Fetch paginated results
        $data['results'] = $this->get_registration_data($filters, $config['per_page'], $offset);

        $this->load->view('superadmin/registration/list', $data);
    }

    private function get_registration_data($filters = [], $limit = 10, $offset = 0) {
        $this->db->select('r.*, s.st_name AS state_name, c.name AS city_name');
        $this->db->from('registration_details r');
        $this->db->join('tbl_state s', 'r.state_id = s.st_id', 'left');
        $this->db->join('tbl_city c', 'r.city_id = c.cid', 'left');

        if (!empty($filters['registration_no'])) $this->db->like('r.Registration_No', $filters['registration_no']);
        if (!empty($filters['deed_type'])) $this->db->like('r.Deed_Type', $filters['deed_type']);
        if (!empty($filters['party_from'])) $this->db->like('r.Party_From', $filters['party_from']);
        if (!empty($filters['party_to'])) $this->db->like('r.Party_To', $filters['party_to']);
        if (!empty($filters['address'])) $this->db->like('r.Address', $filters['address']);

        $this->db->order_by('r.id', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        return $query->result();
    }

    // Add Registration Record
    public function registration_add() {
        $data = [];
        $data['states'] = $this->Mainmodel->getmytable("tbl_state");
        $data['cities'] = $this->Mainmodel->getmytable("tbl_city");

        if ($this->input->post()) {
            $insert = [
                'Registration_No' => $this->input->post('Registration_No', TRUE),
                'Registration_Date' => $this->input->post('Registration_Date'),
                'Deed_Type' => $this->input->post('Deed_Type', TRUE),
                'Party_From' => $this->input->post('Party_From', TRUE),
                'Party_To' => $this->input->post('Party_To', TRUE),
                'Address' => $this->input->post('Address', TRUE),
                'state_id' => $this->input->post('state_id'),
                'city_id' => $this->input->post('city_id'),
                'pn_status' => $this->input->post('pn_status'),
                'path' => $this->input->post('path'),
            ];

            if (!empty($_FILES['pdf_file']['name'])) {
                $img = $this->fileuplod('pdf_file', [
                    'upload_path' => './allimgs/legalservices/title_check/',
                    'allowed_types' => 'gif|jpg|png|jpeg|pdf',
                    'max_size' => '50000'
                ]);
                $insert['pdf_file'] = $img;
            }

            $rw = $this->Mainmodel->adddata("registration_details", $insert);
            if ($rw) {
                $this->session->set_flashdata('msg', '<p style="color: green;">Record added successfully !!</p>');
                redirect(admin_url('registration_list'));
            } else {
                $this->session->set_flashdata('msg', '<p style="color: red;">Record did not add !!</p>');
            }
        }

        $this->load->view('superadmin/registration/add', $data);
    }

    // Edit Registration Record
    public function registration_edit() {
        $get = $this->input->get('id');
        $id = base64_decode($get);
        $data['states'] = $this->Mainmodel->getmytable("tbl_state");
        $data['cities'] = $this->Mainmodel->getmytable("tbl_city");
        $data['row'] = $this->Mainmodel->gettablerow("registration_details", array("id" => $id));

        if ($this->input->post()) {
            $update = [
                'Registration_No' => $this->input->post('Registration_No', TRUE),
                'Registration_Date' => $this->input->post('Registration_Date'),
                'Deed_Type' => $this->input->post('Deed_Type', TRUE),
                'Party_From' => $this->input->post('Party_From', TRUE),
                'Party_To' => $this->input->post('Party_To', TRUE),
                'Address' => $this->input->post('Address', TRUE),
                'state_id' => $this->input->post('state_id'),
                'city_id' => $this->input->post('city_id'),
                'pn_status' => $this->input->post('pn_status'),
                'path' => $this->input->post('path'),
            ];

            if (!empty($_FILES['pdf_file']['name'])) {
                $img = $this->fileuplod('pdf_file', [
                    'upload_path' => './allimgs/legalservices/title_check/',
                    'allowed_types' => 'gif|jpg|png|jpeg|pdf',
                    'max_size' => '50000'
                ]);
                $update['pdf_file'] = $img;
            }

            $rw = $this->Mainmodel->updatedata("registration_details", array("id" => $id), $update);
            if ($rw) {
                $this->session->set_flashdata('msg', '<p style="color: green;">Record Updated successfully !!</p>');
                redirect(admin_url('registration_list'));
            } else {
                $this->session->set_flashdata('msg', '<p style="color: red;">Record did not update !!</p>');
            }
        }

        $this->load->view('superadmin/registration/edit', $data);
    }

    // Delete Registration Record
    public function registration_delete() {
        $get = $this->input->get('id');
        $id = base64_decode($get);
        $row = $this->Mainmodel->gettablerow("registration_details", array("id" => $id));

        if (!empty($row->pdf_file)) {
            @unlink('./allimgs/legalservices/title_check/' . $row->pdf_file);
        }

        $result = $this->Mainmodel->deleterrow("registration_details", "id", $id);
        if ($result) {
            $this->session->set_flashdata('msg', '<p style="color: green;">Record deleted successfully !!</p>');
        } else {
            $this->session->set_flashdata('msg', '<p style="color: red;">Record did not delete !!</p>');
        }
        redirect(admin_url('registration_list'));
    }

    // Import Registration Records from CSV
    public function registration_import() {
        if (!empty($_FILES['csv_file']['tmp_name'])) {
            $file = $_FILES['csv_file']['tmp_name'];

            if (!is_uploaded_file($file)) {
                show_error('File upload failed.');
                return;
            }

            $csv = fopen($file, 'r');
            if (!$csv) {
                show_error('Unable to open CSV file.');
                return;
            }

            $header = fgetcsv($csv);
            if (!$header) {
                show_error('CSV file is empty or invalid.');
                return;
            }

            $this->load->model('mainmodel');
            $inserted = 0;
            $errors = [];
            $rowNum = 2;

            while (($row = fgetcsv($csv, 10000, ",")) !== false) {
                if (count($row) != count($header)) {
                    $errors[] = "Row {$rowNum}: Column count mismatch.";
                    $rowNum++;
                    continue;
                }

                $data = array_combine($header, $row);
                unset($data['id']);

                $insert = [
                    'Registration_No' => trim($data['Registration_No'] ?? ''),
                    'Registration_Date' => (!empty($data['Registration_Date']) && strtotime($data['Registration_Date']))
                        ? date('Y-m-d', strtotime($data['Registration_Date'])) : null,
                    'Deed_Type' => trim($data['Deed_Type'] ?? ''),
                    'Party_From' => trim($data['Party_From'] ?? ''),
                    'Party_To' => trim($data['Party_To'] ?? ''),
                    'Address' => trim($data['Address'] ?? ''),
                    'state_id' => (int) ($data['state_id'] ?? 0),
                    'city_id' => (int) ($data['city_id'] ?? 0),
                    'pdf_file' => trim($data['pdf_file'] ?? ''),
                    'pn_status' => (in_array($data['pn_status'], ['1', '2'])) ? $data['pn_status'] : '1',
                    'path' => trim($data['path'] ?? ''),
                ];

                if ($this->mainmodel->insert_registration($insert)) {
                    $inserted++;
                } else {
                    $db_error = $this->db->error();
                    $errors[] = "Row {$rowNum}: DB error: " . $db_error['message'];
                }

                $rowNum++;
            }

            fclose($csv);

            if (!empty($errors)) {
                $this->session->set_flashdata('msg', "Inserted: {$inserted}. Errors: <br>" . implode('<br>', $errors));
            } else {
                $this->session->set_flashdata('msg', "All rows imported successfully. Total: {$inserted}");
            }

            redirect(current_url());
        }

        $this->load->view('superadmin/registration/import');
    }
public function toggleRightClick()
{
    $config_file = APPPATH . 'config/custom_config.php';

    // Read current value from file directly (not from memory)
    $lines = file($config_file);
    $new_value = 'true'; // default
    foreach ($lines as $line) {
        if (strpos($line, 'disable_right_click') !== false) {
            if (strpos($line, 'true') !== false) {
                $new_value = 'false';
            }
            break;
        }
    }

    // Write the new value to the file
    $content = "<?php\n";
    $content .= "defined('BASEPATH') OR exit('No direct script access allowed');\n\n";
    $content .= "\$config = array();\n";
    $content .= "\$config['disable_right_click'] = $new_value;\n";

    file_put_contents($config_file, $content);

    // Optional: Force header cache control
    header("Cache-Control: no-cache, must-revalidate");
    header("Expires: Sat, 1 Jan 2000 00:00:00 GMT");

    redirect('admin/dashboard'); // your admin panel URL
}

public function registration_download_csv()
{
    $this->load->dbutil();
    $this->load->helper('file');
    $this->load->helper('download');

    // Apply filters if needed (optional - reuse $this->input->get())
    $query = $this->db
        ->select('id,Registration_No, Deed_Type, Party_From, Party_To, city_id, Address, Registration_Date,pdf_file, state_id, pn_status, path')
        ->from('registration_details') // Replace with your table name
        ->get();

    $delimiter = ",";
    $newline = "\r\n";
    $csv_data = $this->dbutil->csv_from_result($query, $delimiter, $newline);

    force_download('Title_Check_list.csv', $csv_data);
}
public function registration_delete_all() {
    // Only allow for admin/superadmin – add your permission checks here

    $this->db->truncate('registration_details'); // Change to your actual table name

    $this->session->set_flashdata('msg', '<p class="text-success">All records deleted successfully.</p>');
    redirect(admin_url('registration_list')); // Change to your listing page
}

// List of Bank Auctions for Admin
public function auction_list() {
    $this->load->library('pagination');

    // 🔷 Collect filters from GET
    $filters = [
        'bank_name' => $this->input->get('bank_name'),
        'authorized_person' => $this->input->get('authorized_person'),
    ];
    $filters = array_filter($filters);

    // 🔷 Count total auctions with filters
    $this->db->from("tbl_bank_auction");
    if (!empty($filters)) {
        $this->db->group_start();
        if (!empty($filters['bank_name'])) {
            $this->db->like('bank_name', $filters['bank_name']);
        }
        if (!empty($filters['authorized_person'])) {
            $this->db->like('authorized_person_name', $filters['authorized_person']);
        }
        $this->db->group_end();
    }
    $count = $this->db->count_all_results();

    // 🔷 Pagination config
    $config['base_url'] = admin_url('auction_list');
    $config['total_rows'] = $count;
    $config['per_page'] = 10;
    $config['page_query_string'] = TRUE;           // Use GET
    $config['query_string_segment'] = 'offset';    // offset parameter
    $config['reuse_query_string'] = TRUE;          // append GET filters automatically

    // Bootstrap 5 pagination
    $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];

    $this->pagination->initialize($config);

    // 🔷 Fetch offset from GET
    $offset = $this->input->get('offset') ?? 0;

    // 🔷 Fetch paginated results with filters
    $this->db->from("tbl_bank_auction");
    if (!empty($filters)) {
        $this->db->group_start();
        if (!empty($filters['bank_name'])) {
            $this->db->like('bank_name', $filters['bank_name']);
        }
        if (!empty($filters['authorized_person'])) {
            $this->db->like('authorized_person_name', $filters['authorized_person']);
        }
        $this->db->group_end();
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($config['per_page'], $offset);
    $data['auctions'] = $this->db->get()->result();

    // 🔷 Serial numbering & result count
    $data['counting'] = $offset + 1;
    $data['result_count'] = "Showing " . ($offset + 1) . " - " . min($offset + $config['per_page'], $count) . " of " . $count . " Records";

    // 🔷 Load view
    $this->load->view('superadmin/admin_auction_list', $data);
}

public function auction_alert_list() {
    $this->load->library('pagination');

    // 🔷 Collect filters from GET
    $filters = [
        'name' => $this->input->get('name'),
        'phone' => $this->input->get('phone'),
    ];
    $filters = array_filter($filters);

    // 🔷 Count total alerts with filters
    $this->db->from("tbl_auction_alerts");
	$this->db->where('status', 'active');
    if (!empty($filters)) {
        $this->db->group_start();
        if (!empty($filters['name'])) {
            $this->db->like('name', $filters['name']);
        }
        if (!empty($filters['phone'])) {
            $this->db->like('phone', $filters['phone']);
        }
        $this->db->group_end();
    }
    $count = $this->db->count_all_results();

    // 🔷 Pagination config
    $config['base_url'] = admin_url('auction_alert_list');
    $config['total_rows'] = $count;
    $config['per_page'] = 10;
    $config['page_query_string'] = TRUE;           // Use GET
    $config['query_string_segment'] = 'offset';    // offset parameter
    $config['reuse_query_string'] = TRUE;          // append GET filters automatically

    // Bootstrap 5 pagination
    $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];

    $this->pagination->initialize($config);

    // 🔷 Fetch offset from GET
    $offset = $this->input->get('offset') ?? 0;

    // 🔷 Fetch paginated results with filters
    $this->db->from("tbl_auction_alerts");
	$this->db->where('status', 'active');
    if (!empty($filters)) {
        $this->db->group_start();
        if (!empty($filters['name'])) {
            $this->db->like('name', $filters['name']);
        }
        if (!empty($filters['phone'])) {
            $this->db->like('phone', $filters['phone']);
        }
        $this->db->group_end();
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($config['per_page'], $offset);
    $data['alerts'] = $this->db->get()->result();

    // 🔷 Serial numbering & result count
    $data['counting'] = $offset + 1;
    $data['result_count'] = "Showing " . ($offset + 1) . " - " . min($offset + $config['per_page'], $count) . " of " . $count . " Records";

    // 🔷 Load view
    $this->load->view('superadmin/admin_auction_alerts', $data);
}

 public function delete_auction()
{
    $id = $this->input->post('id');

    if (empty($id)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Invalid auction ID'
        ]);
        return;
    }
    // soft delete update data
    $update = [ 'status' => 'cancelled'];

    $rw = $this->Mainmodel->updatedata(
        'tbl_auction_alerts',
        ['id' => $id],
        $update
    );

    if ($rw) {
        echo json_encode([
            'status'  => true,
            'message' => 'Auction deleted successfully'
        ]);
    } else {
        echo json_encode([
            'status'  => false,
            'message' => 'Auction not found or already deleted'
        ]);
    }
}

//new code corn
	public function cornData(){
         $this->load->model('CityModel');
         $data['cron_data'] = $this->CityModel->getLogs();
		$this->load->view('superadmin/corn_data',$data);
	}


}