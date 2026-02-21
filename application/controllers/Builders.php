<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Builders extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Builder_model');
        $this->load->library('form_validation');
        $this->load->helper(['download', 'url']);
    }

    public function index() {
        $data['states'] = $this->Builder_model->get_states();
       $data['builders'] = $this->Builder_model->get_builders_with_project_count();

        $this->load->view('front/builders/index', $data);
    }

    public function get_cities() {
        $state_id = $this->input->get('state_id');
        $cities = $this->Builder_model->get_cities_by_state($state_id);

        if ($cities) {
            echo json_encode(['status' => 'success', 'cities' => $cities]);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function search_builders() {
        $state_id = $this->input->get('state_id');
        $city_id = $this->input->get('city_id');
        $keyword = $this->input->get('keyword');
    
        $data['states'] = $this->Builder_model->get_states();
        $data['cities'] = $this->Builder_model->get_cities_by_state($state_id);
        $data['builders'] = $this->Builder_model->get_builders_by_filters($city_id, $keyword); // new method
    
        $this->load->view('front/builders/index', $data);
    }
    
    

    public function builder_projects($builder_id) {
        $builder = $this->Builder_model->get_builder($builder_id);
        $projects = $this->Builder_model->get_projects_by_builder($builder_id);

        $data['builder'] = $builder;
        $data['projects'] = $projects;
        $this->load->view('front/builders/projects', $data);
    }
   
    public function project_documents($project_id) {
        $builder_id = $this->session->userdata('builder_id');
        $documents = $this->Builder_model->get_documents_by_project($project_id);
    
        $data = [
            'builder_id' => $builder_id,
            'project_id' => $project_id, // Passing project_id to the view
            'documents' => $documents
        ];
    
        $this->load->view('front/builders/documents', $data);
    }
    public function view_document($id) {
        $this->load->model('Builder_model'); // already exists
    
        $document = $this->Builder_model->get_document_by_id($id);
    
        if (!$document) {
            show_404();
            return;
        }
    
        $file_path = FCPATH . $document->file_path;

    
        if (file_exists($file_path)) {
            header('Content-Type: ' . mime_content_type($file_path));
            readfile($file_path);
        } else {
            show_404();
        }
    }
    public function download_all_documents($project_id)
    {
        $this->load->model('Builder_model');
    
        $documents = $this->Builder_model->get_documents_by_project($project_id);
    
        if (empty($documents)) {
            show_404();
        }
    
        // Load the Zip library
        $this->load->library('zip');
    
        foreach ($documents as $doc) {
            $file_path = FCPATH . $doc->file_path;
            if (file_exists($file_path)) {
                // Add file to zip using its name in the archive
                $this->zip->read_file($file_path);
            }
        }
    
        // Set the name of the ZIP file and trigger download
        $zip_name = 'project_documents_' . $project_id . '.zip';
        $this->zip->download($zip_name);
    }
     public function download_document($id) {
    $this->load->model('Builder_model');
    $document = $this->Builder_model->get_document_by_id($id);

    if (!$document) {
        show_404();
        return;
    }

    $file_path = FCPATH . $document->file_path;

    if (file_exists($file_path)) {
        $this->load->helper('download');
        force_download($file_path, NULL);
    } else {
        show_404();
    }
}

}
?>
