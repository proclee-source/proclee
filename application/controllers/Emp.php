<?php
class Emp extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('EmpModel');
	}
	public function index(){
        $data= array(
	    'name' => set_value('name'),
	    'mail_id' => set_value('mail_id'),
	    'mob_no' => set_value('mob_no'),
	    'gender' => set_value('gender')
       );
		$this->load->view('feed_data',$data);
	}
	public function feed_data()
	{
        $this->form_validation->set_rules('name', 'Full Name', 'required');
         $this->form_validation->set_rules('mail_id', 'Mail Id', 'required');
         $this->form_validation->set_rules('mob_no', 'Mobile Number', 'required|regex_match[/^[0-9]{10}$/]');
         $this->form_validation->set_rules('gender', 'Gender', 'required');
         //$this->form_validation->set_rules('upload_img', 'Image ', 'required');
         $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');

        if ($this->form_validation->run() == FALSE)
            {   
                $this->index();    
            }
            else{

      $post=$this->input->post();
      $file =  $_FILES['upload_img']['name'];
		 $new=time().$file;	
        


         if($file!='')
			{
			$uploadPath ='assets/upload/';
			$config['upload_path'] = $uploadPath; 
			$config['allowed_types'] = 'gif|jpg|png';
			$config['file_name'] = $new;              
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if($this->upload->do_upload('upload_img')){
			$fileData = array('upload_data'=>$this->upload->data());
			}  
			$data=array(

		       'name'=>$post['name'],
		       'mail_id'=>$post['mail_id'],
		       'contact_no'=>$post['mob_no'],
		       'gender'=>$post['gender'],
		       'image_name'=>$new     
           );  
       
       
      $res=$this->EmpModel->store($data);  
      if($res>0)
      {
        $this->session->set_flashdata('success','Record created successfully');
				redirect(base_url().'index.php/Emp/listing');  
      } }
      else{
      	$this->session->set_flashdata('error','Some Error Occure');
			redirect(base_url().'index.php/Emp/index');
      }   

  }
	}

	public function listing()
	{
       $data['all'] =$this->EmpModel->listing();       
       $this->load->vieW('listing',$data);
	}
     
     public function view_record($id)
     {  $data['fetch_record'] =$this->EmpModel->get_single_record($id);
     
         $this->load->view('edit_record',$data);
     }

     public function update_data()
     {
         $post= $this->input->post();

         $id=$post['id'];
         $file =  $_FILES['upload_img']['name'];
		 $new=time().$file;	
		
        
        
         if($file!='')
			{                                                                   
			$uploadPath ='assets/upload/';
			$config['upload_path'] = $uploadPath; 
			$config['allowed_types'] = 'gif|jpg|png';
			$config['file_name'] = $new;              
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if($this->upload->do_upload('upload_img')){
			$fileData = array('upload_data'=>$this->upload->data());
			}

        $data=array(
		       'name'=>$post['name'],
		       'mail_id'=>$post['mail_id'],
		       'contact_no'=>$post['mob_no'],
		       'gender'=>$post['gender'],
		       'image_name'=>$new     
           );  

        
    }else{
      $data=array(

		       'name'=>$post['name'],
		       'mail_id'=>$post['mail_id'],
		       'contact_no'=>$post['mob_no'],
		       'gender'=>$post['gender'],
		       
		       );  


    }
        $res = $this->EmpModel->updateData($id,$data);
     if($res > 0)
				{
					
		$this->session->set_flashdata('success','record successfully updated');
					redirect(base_url().'index.php/Emp/listing');
				}
				else{
				   
					$this->session->set_flashdata('error','No Data Change');
				redirect(base_url().'index.php/Emp/listing');
				}



     }
public function del_record($id)
{
  $res=$this->EmpModel->del_record($id);
  if($res==true)
      {
        $this->session->set_flashdata('success','Deleted successfully');
				redirect(base_url().'index.php/Emp/listing');  
      } 
      else{
      	$this->session->set_flashdata('error','Some Error Occure');
			redirect(base_url().'index.php/Emp/listing');
      }   
}

	
}