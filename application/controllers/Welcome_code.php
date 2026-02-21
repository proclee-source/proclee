    <?php

if ($path_info['extension'] == 'pdf' || $path_info['extension'] == 'jpeg') {
    $width = 'width="900"';
    echo "<iframe src=" . base_url() . "allimgs/legalServices/reraNotice/" . $data->pn_img . " " . $width . "  height='500' class='d-flex  m-auto'></iframe>";
} else {
    $width = 'style="width:100%"';
    echo "<img src=" . base_url() . "allimgs/legalServices/reraNotice/" . $data->pn_img . " class='d-flex m-auto img-fluid' >";
    
}

    public function searchnoticeform()
    {
        $post = $this->input->post();
        
        if (!empty($_GET)) {
            $condition = array(
            'delete_status' => 2,
            );
            if (!empty($this->input->get('n_name'))) {
                if ($this->input->get('n_name') != 'all') {
                    $condition['news_id'] = $this->input->get('n_name');
                    //$condition['news_id']='';
                }
            }
            if (!empty($this->input->get('purpose'))) {
                if ($this->input->get('purpose') != 'all') {
                    $condition['nt_id'] = $this->input->get('purpose');
                    //$condition['nt_id']='';
                }
                
            }
            if (!empty($this->input->get('state_id'))) {
                $condition['state_id'] = $this->input->get('state_id');
            }
            if (!empty($this->input->get('city_id'))) {
                $condition['city_id'] = $this->input->get('city_id');
            }
            if (!empty($this->input->get('from_date'))) {
                $condition['publish_date>='] = date('Y-m-d', strtotime($this->input->get('from_date')));
            }
            if (!empty($this->input->get('to_date'))) {
                $condition['publish_date<='] = date('Y-m-d', strtotime($this->input->get('to_date')));
            }
            if (!empty($this->input->get('name'))) {
                $condition['name'] = $this->input->get('name');
            }
            if (!empty($this->input->get('plot_no'))) {
                $condition['plot_no'] = $this->input->get('plot_no');
            }
            if (!empty($this->input->get('khasra_no'))) {
                $condition['khasra_no'] = $this->input->get('khasra_no');
            }
            if (!empty($this->input->get('colony_name'))) {
                $condition['colony_name'] = $this->input->get('colony_name');
            }
            if (!empty($this->input->get('area'))) {
                $condition['town'] = $this->input->get('area');
            }
            if (!empty($this->input->get('tehsil'))) {
                $condition['tehsil'] = $this->input->get('tehsil');
            }
            if (!empty($this->input->get('address'))) {
                $condition['address'] = $this->input->get('address');
            }
            //   print_r($condition);
            //   die();
            
            if (!empty($this->input->get('word_type')) && $this->input->get('word_type') == 'anyword') {
                
                $punlicnotice = $this->Mainmodel->searchadvacenotice('tbl_public_notice', $condition);
            } else {
                
                $punlicnotice = $this->Mainmodel->getdata('tbl_public_notice', $condition);
            }
            $img = "'image'";
            $fullimg = "'fullimage'";
            $details = "'detail'";
            // print_r($punlicnotice);
            // die();
            if (isset($punlicnotice) && !empty($punlicnotice)) {
                foreach ($punlicnotice as $value) {
                    $news = getablerow('tbl_newspaper', array('news_id' => $value->news_id));
                    $address = substr($value->address, 0, 50);
                    $html = '<div class="row">
                    <div class="col-lg-12 m-auto">
                    <div class="noticeafter">
                    <h4><strong>Name: </strong>' . $value->name . '</h4>
                    <p><strong>Address: </strong>' . $address . '.....<a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="' . $value->address . '">Read More</a></p>
                    <p><strong>Type Of Notice: </strong>' . $value->purpose . '</p>
                    <p><strong>News Paper: </strong>' . $news->name . '</p>
                    <p><strong>Type Of Property: </strong> ' . $value->land_type . '</p>
                    <p><strong> Notice Published Date: </strong> ' . date('d-m-Y', strtotime($value->publish_date)) . '</p>
                    <div class="d-flex">
                    <a class="btn" onclick="viewnotice(' . $value->pn_id . ',' . $img . ')" href="javascript:void(0)">View Notice</a>
                    <a class="btn"  onclick="viewnotice(' . $value->pn_id . ',' . $fullimg . ')" href="javascript:void(0)">View Full Page</a>
                    <a class="btn"  onclick="viewnotice(' . $value->pn_id . ',' . $details . ')" href="javascript:void(0)">View Details</a>
                    </div>
                    </div>
                    </div>
                    </div>';
                    
                    echo $html;
                }
            } else {
                if ($this->session->userdata('userLoginID')) {
                    $public_link = 'legal/public-notice-update-form';
                }else {
                    $public_link = 'user-login';
                    $this->session->set_userdata('firstRefererLink', 'legal/public-notice-update-form');
                }
                $html = '<div class="col-lg-8 col-md-8 m-auto text-center">
                <div class="noticeafterss mt-2">
                <h2 class="text-danger">Your search data is not in our databank</h2>
                <p>Kindly upload related data as per updation format, so that other could be benefited. </p>
                <a href=' . base_url($public_link) . '> <button type="button" class="btn btn-success mb-2"> Click Here </button>  </a>
                </div>
                </div>';
                echo $html;
            }
        }
        
    }
    
     public function feedback_form()
    {
      
        if($this->input->post())
        {
            if ($this->input->post()) {
                $this->form_validation->set_rules('name', 'Name', 'required');
                $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|max_length[10]|min_length[10]');
                $this->form_validation->set_rules('subject', 'Subject', 'required');
                $this->form_validation->set_rules('message', 'Message', 'required');
                $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
                if ($this->form_validation->run() == true) {
                    $post_data = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'subject' => $this->input->post('subject'),
                    'message' => $this->input->post('message')
                    );
                    
                    $data['insert_data'] = $this->Mainmodel->adddata('tbl_feedback', $post_data);
                    if ($data) {
                        $data['success_message'] = "Thanks For Feedback Us!";
                        redirect(base_url('feedback-form'));
                    } else {
                        $data['error_message'] = "Oops! Somthing Went Wrong Please Try Again!";
                        redirect(base_url('feedback-form'));
                    }
                }
            }
        }
        $this->load->view('front/feedback_form');
    }     

    public function viewnotice()
    {
        require_once("assets/admins/vendor/autoload.php");
        require_once("assets/admins/config-cloud.php");
        $type = $this->input->get('detailtype');
        $id = $this->input->get('id');
        $data = $this->Mainmodel->gettablerow('tbl_public_notice', array('pn_id' => $id));
        if (!empty($data)) {
            if ($type == 'image') {
                $path = base_url() . "allimgs/legalServices/publicNotice/notice/" . $data->pn_img;
                
                if ($data->pn_img != "" && $data->pn_img != "Not Available" && $data->pn_img != "Not mentioned" && $data->pn_img != "Not Mentioned") {
                    $path_info = pathinfo($path);
                    if ($path_info['extension'] == 'pdf') {
                        $width = 'width="900"';
                        echo "<iframe src=" . base_url() . "allimgs/legalServices/publicNotice/notice/" . $data->pn_img . " " . $width . "  height='500' class='d-flex  m-auto'></iframe>";
                    } else {
                        $width = 'style="width:100%"';
                        echo "<img src=" . base_url() . "allimgs/legalServices/publicNotice/notice/" . $data->pn_img . " class='d-flex m-auto img-fluid' >";
                    }  
                    
                } else { ?>
                    <img src="<?= base_url() ?>allimgs/nodatafound.png" class='d-flex m-auto img-fluid' >
                <?php }
                
            } elseif ($type == 'fullimage') {
                // View Full Page
                $fullimgpath = base_url() . "allimgs/legalServices/publicNotice/notice/" . $data->full_img;
                if ($data->full_img != "" && $data->full_img != "Not Available" && $data->full_img != "Not mentioned" && $data->full_img != "Not Mentioned") {
                    $path_info = pathinfo($fullimgpath);
                    if ($path_info['extension'] == 'pdf') {
                        $width = 'width="900"';
                        echo "<iframe src=" . base_url() . "allimgs/legalServices/publicNotice/notice/" . $data->full_img . " " . $width . "  height='500' class='d-flex  m-auto'></iframe>";
                    } else {
                        $width = 'style="width:100%"';
                        echo "<img src=" . base_url() . "allimgs/legalServices/publicNotice/notice/" . $data->full_img . " class='d-flex m-auto img-fluid' >";
                    }  
                    
                } else { ?>
                    <img src="<?= base_url() ?>allimgs/nodatafound.png" class='d-flex m-auto img-fluid' >
                <?php }   
               
            } 
            else {
                $value = $data;
                $news = getablerow('tbl_newspaper', array('news_id' => $value->news_id));
                ?>
                <div class="row">
                <div class="col-lg-12 m-auto">
                <div class="noticeafter mt-0">
                <h4><strong>Name: </strong> <?= $value->name ?></h4>
                <p><strong>Address: </strong> <?= $value->address ?></p>
                <p><strong>Purpose: </strong> <?= $value->purpose ?></p>
                <p><strong>News Paper: </strong> <?= $news->name ?></p>
                <p><strong>Type Of Property: </strong> <?= $value->land_type ?></p>
                <p><strong>Advocate Name: </strong> <?= $value->advo_name ?></p>
                <p><strong>Advocate Number: </strong> <?= $value->advo_cno ?></p>
                <p><strong>Published Date: </strong> <?= date('d-m-Y', strtotime($value->publish_date)) ?></p>
                </div>
                </div>
                </div>
                <?php
            }
        } else {
            echo "Somthing went wrong.";
        }
    }


public function certificatedatatncp($likecon)
	{
		$this->db->select('mt.name as name, LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.colony_name as colony_name, mt.town as town, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id');
		if ($likecon[0]['plot_no'] != '') {

			$find_con = $likecon[0]['plot_no'];
			$find_col = "plot_no";
			$this->db->where("find_in_set('$find_con', mt.plot_no)");
		}
		if ($likecon[0]['khasra_no'] != '') {
			$find_con = $likecon[0]['khasra_no'];
			$find_col = "khasra_no";
			$this->db->where("find_in_set('$find_con', mt.khasra_no)");
		}
		if ($likecon[0]['name'] != '') {
			$find_con = $likecon[0]['name'];
			$find_col = "name";
			$this->db->like('mt.name', $likecon[0]['name'], 'both');
			// $this->db->where("find_in_set('$find_con', name)");
		}
		if ($likecon[0]['colony_name'] != '') {
			$find_con = $likecon[0]['colony_name'];
			$find_col = "colony_name";
			$this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
			// $this->db->where("find_in_set('$find_con', colony_name)");
		}
		if ($likecon[0]['town'] != '') {
			$find_con = $likecon[0]['town'];
			$find_col = "town";
			$this->db->like('mt.town', $likecon[0]['town'], 'both');
			// $this->db->where("find_in_set('$find_con', colony_name)");
		}
		if ($likecon[0]['address'] != '') {
			$find_con = $likecon[0]['address'];
			$find_col = "address";
			// $this->db->where("find_in_set('$find_con', address)");
			$this->db->like('mt.address', $likecon[0]['address'], 'both');
		}
		if ($likecon[0]['city_id'] != '') {
			// $this->db->where("find_in_set('$find_con', address)");
			$this->db->where('mt.city_id', $likecon[0]['city_id']);
		}
		// $this->db->like($likecon,'both');
		$this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
		$query = $this->db->get('tbl_tncp as mt');
		return $query->result();
	}
    
    public function tncp_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $file_tncp="";
				if (!empty($_FILES['file_tncp']['name'])) {
					$filnename = $_FILES['file_tncp']['tmp_name'];
					$file_tncp  = $this->fileuplod('file_tncp',array('upload_path'=>'./allimgs/legalUpdateServices/tncp/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'type_page'=>1,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'tncp_lay_out'=> $file_tncp
                );
                // print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    $this->session->set_flashdata('success', 'Thanks For Updation!');
                    
                } else {
                    $this->session->set_flashdata('error', 'Oops! Somthing Went Wrong Please Try Again!');
                }
                redirect(current_url());
                
            }
            else {
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/tncp_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        }
        
        
    }



    public function search_tncp()
    {
        
        $post = $this->input->get();
        if (!empty($_GET)) {
            $condition = array(
            'delete_status' => 1,
            );
        if (!empty($this->input->get('p_tittle'))) {
            $condition['name'] = $this->input->get('p_tittle');
        }
        
        if (!empty($post['state_id'])) {
            $condition['state_id'] = $this->input->get('state_id');
        }
        if (!empty($post['city_id'])) {
            $condition['city_id'] = $this->input->get('city_id');
        }
        if (!empty($this->input->get('plot_no'))) {
            $condition['plot_no'] = $this->input->get('plot_no');
            $plot = $this->input->get('plot_no');
        } else {
            $plot = '';
        }
        if (!empty($this->input->get('khasra_no'))) {
            $condition['khasra_no'] = $this->input->get('khasra_no');
        }
        if (!empty($this->input->get('colony_name'))) {
            $condition['colony_name'] = $this->input->get('colony_name');
        }
        if (!empty($this->input->get('area'))) {
            $condition['town'] = $this->input->get('area');
        }
        if (!empty($this->input->get('tehsil'))) {
            $condition['tehsil'] = $this->input->get('tehsil');
        }
            
        if (!empty($this->input->get('address'))) {
            $condition['address'] = $this->input->get('address');
        }
        if (!empty($this->input->get('word_type')) && $this->input->get('word_type') == 'anyword') {
            
            
            $punlicnotice = $this->Mainmodel->searchadvacenotice('tbl_tncp', $condition);
            
        } else {
            $punlicnotice = $this->Mainmodel->getdata('tbl_tncp', $condition);
        }
        
        $html = '';
        $img = "'image'";
        $details = "'detail'";
        $flat = "'$plot'";
        if (isset($punlicnotice) && !empty($punlicnotice)) {
            foreach ($punlicnotice as $value) {
                if ($plot == '') {
                    $plot_no = substr($value->plot_no, 0, 70) . '....';
                } else {
                    $plot_no = $plot;
                }
                $address = substr($value->address, 0, 50);
                $html .= '<div class="row">
                <div class="col-lg-12 m-auto">
                <div class="noticeafter">
                <h4><strong>Project Name: </strong>' . $value->name . '</h4>
                <p><strong>Address: </strong>' . $address . '.....<a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="' . $value->address . '">Read More</a></p>
                <p><strong>Project Title: </strong> ' . $value->p_tittle . '</p>
                <p><strong>Plot No: </strong>' . $plot_no . '</p>
                
                <div class="d-flex">
                <a class="btn" onclick="viewnotice(' . $value->id . ',' . $img . ')" href="javascript:void(0)">View TNCP</a>
                <a class="btn"  onclick="viewnotice(' . $value->id . ',' . $details . ',' . $flat . ')" href="javascript:void(0)">View Details</a>
                </div>
                </div>
                </div>
                </div>';
                
                
            }
            echo $html;
            } else {
                if ($this->session->userdata('userLoginID')) {
                    $tncp_link = 'legal/tncp-update-form';
                }else {
                    $tncp_link = 'user-login';
                    $this->session->set_userdata('firstRefererLink', 'legal/tncp-update-form');
                }
                $html .= '<div class="col-lg-9 m-auto">';
                $html .= '<div class="noticeafterss mt-2">';
                $html .= '<h2 class="text-danger">Your search data is not in our databank</h2>';
                $html .= '<p>Kindly upload related data as per updation format, so that other could be benefited. </p>';
                $html.='<a href=' . base_url($tncp_link) .'> <button type="button" style="margin-left:250px;" class="btn btn-success mb-2" > Click Here </button></a>';
                $html .= '</div>';
                $html .= '</div>';
                echo $html;
            }
        }
    }




    


    ?>

<section class="search_notice bg-blue pt-3" id="">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-2">
                <div class="heading">
                    <h2>Updation Form For T&CP Project </h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>

                <?php 
				if($this->session->has_userdata('error')){
					?>
					<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
						<i class="uil uil-exclamation-octagon me-2"></i>
						<?= strip_tags($this->session->flashdata('error')) ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
					<?php
					}
				?>
				<?php 
				if($this->session->has_userdata('success')){
					?>
					<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
						<i class="uil uil-exclamation-octagon me-2"></i>
						<?= strip_tags($this->session->flashdata('success')) ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
					<?php
					}
				?>

                <form action="<?php current_url() ?>" method="post" enctype="multipart/form-data">
                <?= csrftoken() ?>
                    <div class="formsection m-auto">

                        <div class="row">
                            <div class="col-lg-6 col-md-6">

                                <div class="form-group mb-3">
                                    <label for="name"><b class=""> Name</b> </label>
                                    <input type="text" required="" name="name" id="name" placeholder="Name"
                                        class="form-control">
                                        
                                </div>
                            </div>


    
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="state_id"><b class=""> State</b> </label>
                                    <select class="form-control" required="" name="state_id" id="state_id"
                                        onfocus="selectcity(this.value)">
                                        <?php if (!empty($statedata)) {
                                            foreach ($statedata as $value) { ?>
                                                <option value="<?= $value->st_id ?>">
                                                    <?= $value->st_name ?>
                                                </option>
                                            <?php }
                                        } ?>
                                    </select>
                                
                                </div>
                            </div>
                            <div class="col-lg-6  col-md-6">
                                <div class="form-group mb-3">
                                    <label for="city_id"><b class=""> City</b> </label>
                                    <select class="form-select" required="" onclick="selectcity($('#state_id').val())" name="city_id" id="city_id">
                                        <option value="">Select City</option>
                                    </select>
                                
                                </div>
                            </div>


                            <div class="col-lg-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="tehsil"><b class=""> Tehsil</b> </label>
                                    <input class="form-control" required="" id="tehsil" placeholder="Tehsil" name="tehsil">
                                
                                </div>
                            </div>


                            <div class="col-lg-12  col-md-6">
                                <div class="form-group mb-3">
                                    <label for="address"><b class=""> Address</b> </label>
                                    <textarea class="form-control" required="" placeholder="Address" id="address"
                                        name="address"></textarea>
                                    
                                </div>
                            </div>

                            <div class="d-flex ">
                                <div class="mb-2">
                                    <input class="" type="checkbox" id="tncp_lay_out" name="tncp_lay_out" class="">
                                    <label for="">T&CP lay-out</label>
                                </div>

                            </div>

                            <div class="row " id="tncpshow" style="display:none">
                                <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " >
                                    <label class="form-label" for="validationCustom04">T&CP lay-out<span
                                            class="text-danger">*</span></label>
                                    <div class="drop-zone">
                                        <input type="file" name="file_tncp" accept=".jpg, .jpeg, .png, .pdf" id="file_tncp" class="drop-zone__input pb-2">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="mb-3">
                                    <input class="" type="checkbox" required="" id="documents">
                                    <label for="documents">  The above attached documents are correct and authenticated as per best of my/our knowledge.</label>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <button class="btn" type="submit">Submit</button>

                            </div>
                        </div>
                    </div>

                </form>


            </div>
        </div>

    </div>



</section>


<?php 


function certifiate_contact()
                                                                                                                                                                        {
                                                                                                                                                                            $staus = [];
                                                                                                                                                                            if (function_exists('date_default_timezone_set')) {
                                                                                                                                                                                date_default_timezone_set("Asia/Kolkata");
                                                                                                                                                                            }
                                                                                                                                                                            
                                                                                                                                                                            // then use the date functions, not the other way around
                                                                                                                                                                            $date = date("Y-m-d, h:i:sa");
                                                                                                                                                                            $created_at = array("created_at" => $date);
                                                                                                                                                                            
                                                                                                                                                                            // then use the date functions, not the other way around
                                                                                                                                                                            
                                                                                                                                                                            $data = $_POST;
                                                                                                                                                                            
                                                                                                                                                                            // $public =$this->Mainmodel->getstatusrow("tbl_public_notice",array('plot_no'=>$data['sel_plot_no'],'khasra_no'=>$data['sel_khasra_no'],'name'=>$data['sel_name']));
                                                                                                                                                                            
                                                                                                                                                                            $public_purchase = $this->Mainmodel->getstatusrow("tbl_public_notice", array('nt_id' => '58', 'plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no']), array('name' => $data['sel_name'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
                                                                                                                                                                            
                                                                                                                                                                            $public_dispute = $this->Mainmodel->getstatusrow("tbl_public_notice", array('nt_id' => '25', 'plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no']), array('name' => $data['sel_name'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
                                                                                                                                                                            
                                                                                                                                                                            $court = $this->Mainmodel->getstatusrow("tbl_property_courtcase", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no']), array('name' => $data['sel_name'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
                                                                                                                                                                            
                                                                                                                                                                            $tncp = $this->Mainmodel->getstatusrow("tbl_tncp", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no']), array('colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
                                                                                                                                                                            
                                                                                                                                                                            $rera = $this->Mainmodel->getstatusrow("tbl_rera", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no']), array('colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
                                                                                                                                                                            
                                                                                                                                                                            $auction = $this->Mainmodel->getstatusrow("tbl_auction_notice", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no']), array('name' => $data['sel_name'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
                                                                                                                                                                            
                                                                                                                                                                            if (!empty($public_purchase)) {
                                                                                                                                                                                $staus['publicnotice'] = 1;
                                                                                                                                                                            }
                                                                                                                                                                            if (!empty($public_dispute)) {
                                                                                                                                                                                $staus['property_dispute'] = 1;
                                                                                                                                                                            }
                                                                                                                                                                            if (!empty($rera)) {
                                                                                                                                                                                $staus['rera'] = 1;
                                                                                                                                                                            } else {
                                                                                                                                                                                $staus['rera'] = "0";
                                                                                                                                                                            }
                                                                                                                                                                            if (!empty($court)) {
                                                                                                                                                                                $staus['courtcase'] = 1;
                                                                                                                                                                            }
                                                                                                                                                                            if (!empty($tncp)) {
                                                                                                                                                                                $staus['tncp'] = 1;
                                                                                                                                                                            } else {
                                                                                                                                                                                $staus['tncp'] = 0;
                                                                                                                                                                            }
                                                                                                                                                                            if (!empty($auction)) {
                                                                                                                                                                                $staus['auction'] = 1;
                                                                                                                                                                            }
                                                                                                                                                                            $this->session->set_userdata('statustable', $staus);
                                                                                                                                                                            //
                                                                                                                                                                            
                                                                                                                                                                            $amount = $this->Mainmodel->gettablerow("tbl_amount", array('id' => 1));
                                                                                                                                                                            $final_data = array_merge($created_at, $data);
                                                                                                                                                                            $final_data['amount'] = $amount->amount;
                                                                                                                                                                            
                                                                                                                                                                            $status = $this->session->userdata('statustable');
                                                                                                                                                                            $searchdata = $this->session->userdata('serchdata');
                                                                                                                                                                            $fdata = array_merge($final_data, $searchdata, $status);
                                                                                                                                                                            // print_r($final_data);
                                                                                                                                                                            //   die();
                                                                                                                                                                            $this->db->insert('certificate_contact', $fdata);
                                                                                                                                                                            //         print_r($this->db->last_query());
                                                                                                                                                                            // die();
                                                                                                                                                                            $insert_id = $this->db->insert_id();
                                                                                                                                                                            
                                                                                                                                                                            if ($insert_id != '') {
                                                                                                                                                                                $this->session->set_userdata('certi_payid', $insert_id);
                                                                                                                                                                                redirect(base_url('welcome/paymetgateway'));
                                                                                                                                                                                // $this->session->set_userdata('userdata',$final_data);
                                                                                                                                                                                //   echo ("<script LANGUAGE='JavaScript'>
                                                                                                                                                                                // window.alert('Succesfully submited');
                                                                                                                                                                                // window.location.href='serchcertificate';
                                                                                                                                                                                // </script>");
                                                                                                                                                                                //  echo "<script>alert('successfully submited.')</script>";
                                                                                                                                                                            }
                                                                                                                                                                            
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        function paymetgateway()
                                                                                                                                                                        {
                                                                                                                                                                            // die();
                                                                                                                                                                            if (!$this->session->userdata('certi_payid')) {
                                                                                                                                                                                redirect(base_url());
                                                                                                                                                                            }
                                                                                                                                                                            $orderid = "Proclee-" . $this->session->userdata('certi_payid');
                                                                                                                                                                            
                                                                                                                                                                            $updatedata = $this->Mainmodel->updatedata('certificate_contact', array('id' => $this->session->userdata('certi_payid')), array('order_id' => $orderid));
                                                                                                                                                                            $data['payment'] = $this->Mainmodel->gettablerow("certificate_contact", array('id' => $this->session->userdata('certi_payid')));
                                                                                                                                                                            $this->load->view('front/payment', $data);
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        function paymentvarify()
                                                                                                                                                                        {
                                                                                                                                                                            //die();
                                                                                                                                                                            if (!$this->session->userdata('certi_payid')) {
                                                                                                                                                                                redirect(base_url());
                                                                                                                                                                            }
                                                                                                                                                                            $get_data = $this->Mainmodel->gettablerow("certificate_contact", array('id' => $this->session->userdata('certi_payid')));
                                                                                                                                                                            $updatedata = $this->Mainmodel->updatedata('certificate_contact', array('id' => $this->session->userdata('certi_payid')), array('payment_id' => $_POST['payment_id'], 'payment_status' => 1));
                                                                                                                                                                            
                                                                                                                                                                            $msg = "Dear " . $get_data->uname . ", Thanks for choosing Proclee.com. We have received your request for Proclee Property Verification Certificate. You will receive the Verification certificate on provided E-mail and Mobile Number shortly. In case of any queries or feedback, kindly E-mail at feedback@proclee.com. Proclee";
                                                                                                                                                                            
                                                                                                                                                                            $send_sms = $this->main_lib->send_sms($get_data->mobile, $msg, '1707167030605772295');
                                                                                                                                                                            $this->session->unset_userdata('certi_payid');
                                                                                                                                                                            redirect(base_url('welcome/certifiate_success'));
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        function certifiate_success()
                                                                                                                                                                        {
                                                                                                                                                                            
                                                                                                                                                                            
                                                                                                                                                                            //  echo "<h4>Thank You for Connect Us!!</h4>
                                                                                                                                                                            //      <a href='".base_url('welcome/serchcertificate')."'><button>Go Back To Home</button></a>";
                                                                                                                                                                            //redirect(base_url('welcome/searchcertificate'));
                                                                                                                                                                            $this->load->view('front/payment_success');
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        function certifiate_cancel()
                                                                                                                                                                        {
                                                                                                                                                                            $this->session->unset_userdata('certi_payid');
                                                                                                                                                                            
                                                                                                                                                                            //  echo "<h4>Thank You for Connect Us!!</h4>
                                                                                                                                                                            //      <a href='".base_url('welcome/serchcertificate')."'><button>Go Back To Home</button></a>";
                                                                                                                                                                            //redirect(base_url('welcome/searchcertificate'));
                                                                                                                                                                            $this->load->view('front/payment_cancel');
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        
                                                                                                                                                                        public function test()
                                                                                                                                                                        {
                                                                                                                                                                            $this->load->library('PHPMailer_Lib');
                                                                                                                                                                            $this->phpmailer_lib->sendmailfun("Pragati", "pragati.bhati@insigniawm.com");
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        
                                                                                                                                                                        
                                                                                                                                                                        //////////  Property Portfolio //////////////////////////////////////////////
                                                                                                                                                                        
                                                                                                                                                                        
                                                                                                                                                                        public function property_portfolio_management()
                                                                                                                                                                        {
                                                                                                                                                                            $data['process_data'] = $this->Mainmodel->getdata('tbl_property_process', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
                                                                                                                                                                            $data['usp_data'] = $this->Mainmodel->getdata('tbl_property_service_data', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
                                                                                                                                                                            $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_property_services', array('cat_id ' => 1));
                                                                                                                                                                            $data['pro_usp'] = $this->Mainmodel->getdata('tbl_property_usp', array('sid ' => 1, 'd_status!=' => 1, 'status' => 1), 'desc', 'd_id');
                                                                                                                                                                            $data['testimonial'] = $this->Mainmodel->getdata('tbl_property_testimonial', array('sid ' => 1, 'd_status!=' => 1, 'status' => 1));
                                                                                                                                                                            $this->load->view('front/property_portfolio_management', $data);
                                                                                                                                                                            
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        public function property_management()
                                                                                                                                                                        {
                                                                                                                                                                            $data['process_data'] = $this->Mainmodel->getdata('tbl_property_process', array('sid ' => 2, 'status' => 1, 'd_status!=' => 1), 'desc');
                                                                                                                                                                            $data['usp_data'] = $this->Mainmodel->getdata('tbl_property_service_data', array('sid ' => 2, 'status' => 1, 'd_status!=' => 1), 'desc');
                                                                                                                                                                            $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_property_services', array('cat_id ' => 2));
                                                                                                                                                                            $data['pro_usp'] = $this->Mainmodel->getdata('tbl_property_usp', array('sid ' => 2, 'd_status!=' => 1, 'status' => 1), 'desc', 'd_id');
                                                                                                                                                                            $data['testimonial'] = $this->Mainmodel->getdata('tbl_property_testimonial', array('sid ' => 2, 'd_status!=' => 1, 'status' => 1));
                                                                                                                                                                            $this->load->view('front/property_management', $data);
                                                                                                                                                                            
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        public function property_enquiry()
                                                                                                                                                                        {
                                                                                                                                                                            
                                                                                                                                                                            $data = array();
                                                                                                                                                                            $name = $this->input->post('name');
                                                                                                                                                                            if ($this->input->post()) {
                                                                                                                                                                                if ($this->input->post('subject') == 'Portfolio') {
                                                                                                                                                                                    $success = 'success';
                                                                                                                                                                                    $error = 'error';
                                                                                                                                                                                } elseif ($this->input->post('subject') == 'Management') {
                                                                                                                                                                                    $success = 'success';
                                                                                                                                                                                    $error = 'error';
                                                                                                                                                                                } elseif ($this->input->post('subject') == 'Callback Request') {
                                                                                                                                                                                    $success = 'true';
                                                                                                                                                                                    $error = 'false';
                                                                                                                                                                                } else {
                                                                                                                                                                                    $sucess = "success";
                                                                                                                                                                                    $error = "error";
                                                                                                                                                                                }
                                                                                                                                                                                
                                                                                                                                                                                $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
                                                                                                                                                                                $this->form_validation->set_rules('name', 'Name', 'required');
                                                                                                                                                                                $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                                                                                                                                                                                $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|max_length[10]|min_length[10]');
                                                                                                                                                                                
                                                                                                                                                                                if ($this->form_validation->run() == FALSE) {
                                                                                                                                                                                    $this->session->set_flashdata($error, validation_errors());
                                                                                                                                                                                    redirect($_SERVER['HTTP_REFERER']);
                                                                                                                                                                                } else {
                                                                                                                                                                                    
                                                                                                                                                                                    $post_data = array(
                                                                                                                                                                                    'name' => $this->input->post('name'),
                                                                                                                                                                                    'email' => $this->input->post('email'),
                                                                                                                                                                                    'phone' => $this->input->post('phone'),
                                                                                                                                                                                    'location' => $this->input->post('location'),
                                                                                                                                                                                    'section' => $this->input->post('section'),
                                                                                                                                                                                    'subject' => $this->input->post('subject'),
                                                                                                                                                                                    );
                                                                                                                                                                                    
                                                                                                                                                                                    $data['insert_data'] = $this->Mainmodel->adddata('tbl_enquiry', $post_data);
                                                                                                                                                                                    if ($data) {
                                                                                                                                                                                        $msg = "Dear " . $name . ", Thanks for choosing Proclee.com. In case of any queries or feedback, kindly E-mail at feedback@proclee.com. Proclee";
                                                                                                                                                                                        
                                                                                                                                                                                        $send_sms = $this->main_lib->send_sms($this->input->post('phone'), $msg, '1707167030601400480');
                                                                                                                                                                                        
                                                                                                                                                                                        $this->session->set_flashdata($success, 'Thanks For Contact We will Get back to you soon!');
                                                                                                                                                                                        redirect($_SERVER['HTTP_REFERER']);
                                                                                                                                                                                    } else {
                                                                                                                                                                                        $this->session->set_flashdata($error, '"Oops! Somthing Went Wrong Please Try Again!');
                                                                                                                                                                                        redirect($_SERVER['HTTP_REFERER']);
                                                                                                                                                                                    }
                                                                                                                                                                                }
                                                                                                                                                                            }
                                                                                                                                                                            //redirect('propertyservice/property-portfolio-management');
                                                                                                                                                                            
                                                                                                                                                                            //$this->load->view('propertyservice/property-portfolio-management');
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                        
                                                                                                                                                                        
                                                                                                                                                                        
                                                                                                                                                                        //////  Property Investment ///////////
                                                                                                                                                                        
                                                                                                                                                                        public function property_investment()
                                                                                                                                                                        {
                                                                                                                                                                            $data['process_data'] = $this->Mainmodel->getdata('tbl_why_investment', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
                                                                                                                                                                            $data['usp_data'] = $this->Mainmodel->getdata('tbl_property_investment_data', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
                                                                                                                                                                            $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_property_investment', array('cat_id ' => 1));
                                                                                                                                                                            $data['pro_usp'] = $this->Mainmodel->getdata('tbl_investment_process', array('sid ' => 1, 'd_status!=' => 1, 'status' => 1), 'asc', 'd_id');
                                                                                                                                                                            $data['testimonial'] = $this->Mainmodel->getdata('tbl_investment_testimonial', array('sid ' => 1, 'd_status!=' => 1, 'status' => 1));
                                                                                                                                                                            $this->load->view('front/property_investment', $data);
                                                                                                                                                                        }
                                                                                                                                                                        
                                                                                                                                                                    }



?>