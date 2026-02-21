<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BuilderController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('BuilderModel');
        $this->load->model('Builder_model'); 
        $this->load->model('Document_model'); 
        $this->load->model('CityModel');
        $this->load->library('upload'); // Load upload library here
        $this->load->library('session'); // Load session library
    }

    // Method for uploading builder, project, and documents
    public function uploadBuilder() {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Inputs
            $builder_name = $this->input->post('builder_name');
            $existing_builder_id = $this->input->post('existing_builder_id');  // From dropdown
            $cid = $this->input->post('city');
            $project_name = $this->input->post('project_name');
            $builder_id = null;
    
            // Validate city
            $city = $this->CityModel->getCityById($cid);
            if (!$city) {
                echo 'Error: Invalid city selected or city not found.';
                return;
            }
    
            // Determine whether to use existing or create new builder
            if (!empty($existing_builder_id)) {
                $builder_id = $existing_builder_id;
            } else {
                // Insert new builder
                $builder_data = [
                    'name' => $builder_name,
                    'cid' => $cid
                ];
                $builder_id = $this->BuilderModel->insertBuilder($builder_data);
            }
    
            if (!$builder_id) {
                echo 'Error: Unable to determine or insert builder.';
                return;
            }
    
            // Insert project
            $project_id = null;
            if (!empty($project_name)) {
                $project_data = [
                    'builder_id' => $builder_id,
                    'name' => $project_name
                ];
                $project_id = $this->BuilderModel->insertProject($project_data);
            }
    
            // Upload documents
            if (!empty($_FILES['documents']['name'][0])) {
                if (!is_dir('./uploads')) {
                    mkdir('./uploads', 0755, true);
                }
    
                $files = $_FILES['documents'];
                for ($i = 0; $i < count($files['name']); $i++) {
                    $_FILES['document']['name'] = $files['name'][$i];
                    $_FILES['document']['type'] = $files['type'][$i];
                    $_FILES['document']['tmp_name'] = $files['tmp_name'][$i];
                    $_FILES['document']['error'] = $files['error'][$i];
                    $_FILES['document']['size'] = $files['size'][$i];
    
                    $config['upload_path'] = './uploads/';
                    $config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx';
                    $config['max_size'] = 10240;
                    $config['file_name'] = uniqid();
    
                    $this->upload->initialize($config);
    
                    if ($this->upload->do_upload('document')) {
                        $upload_data = $this->upload->data();
    
                        $document_data = [
                            'name' => $upload_data['client_name'],
                            'project_id' => $project_id,
                            'file_path' => 'uploads/' . $upload_data['file_name']
                        ];
    
                        $this->BuilderModel->insertDocument($document_data);
                    } else {
                        echo 'Upload error: ' . $this->upload->display_errors();
                    }
                }
            }
    
            $this->session->set_flashdata('success', 'Builder, Project, and Documents uploaded successfully!');
            redirect('admin/builders');
    
        } else {
            // Show the upload form
            $data['builder_data'] = $this->BuilderModel->get_all_builders_with_projects_and_docs();
            $data['states'] = $this->BuilderModel->getStates();
            $data['existing_builders'] = $this->Builder_model->getAllBuilders();  // For dropdown
            $this->load->view('superadmin/upload_Builder', $data);
        }
    }
    
    
    // In BuilderController.php
public function project_documents($project_id)
{
    // Fetch builder and project details
    $data['builder_project'] = $this->BuilderModel->get_builder_and_project_by_id($project_id);

    // Fetch documents for the project
    $data['documents'] = $this->DocumentModel->get_documents_by_project($project_id);

    // Debugging step: Check if data is being passed correctly
    if (empty($data['builder_project'])) {
        echo 'No builder or project data found.';
        exit;
    }

    // Load the view
    $this->load->view('front/builders/documents', $data);
}



// pending builders upload

public function uploadPendingBuilder() {
    $builder_name = $this->input->post('builder_name');
    $state_id = $this->input->post('state_id');
    $city_id = $this->input->post('city');
    $project_name = $this->input->post('project_name');
    $documents = $_FILES['documents'];

    // Insert into pending builder
    $builder_data = [
        'name' => $builder_name,
        // 'sid' => $state_id,
        'cid' => $city_id,
        // 'created_at' => date('Y-m-d H:i:s')
    ];
    $builder_id = $this->BuilderModel->insertPendingBuilder($builder_data);

    // Insert into pending project
    $project_data = [
        'builder_id' => $builder_id,
        'name' => $project_name,
        'created_at' => date('Y-m-d H:i:s')
    ];
    $project_id = $this->BuilderModel->insertPendingProject($project_data);

    // Upload documents and save to pending
    if (!empty($documents['name'][0])) {
        $count = count($documents['name']);
        for ($i = 0; $i < $count; $i++) {
            $_FILES['file']['name'] = $documents['name'][$i];
            $_FILES['file']['type'] = $documents['type'][$i];
            $_FILES['file']['tmp_name'] = $documents['tmp_name'][$i];
            $_FILES['file']['error'] = $documents['error'][$i];
            $_FILES['file']['size'] = $documents['size'][$i];

            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = '*';
            $config['file_name'] = time() . '_' . $_FILES['file']['name'];

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                $upload_data = $this->upload->data();
                $doc_data = [
                    'project_id' => $project_id,
                    'file_path' => 'uploads/' . $upload_data['file_name'],
                    'name' => $upload_data['orig_name'],
                    // 'uploaded_at' => date('Y-m-d H:i:s')
                ];
                $this->BuilderModel->insertPendingDocument($doc_data);
            }
        }
    }

    $this->session->set_flashdata('success', 'Pending Builder, Project & Documents uploaded successfully.');
    redirect('BuilderController/uploadStagingBuilder'); // Update to correct redirect path
}


public function approveBuilderPage() {
    $data['pending_builders'] = $this->BuilderModel->getPendingBuildersWithDetails();
    $this->load->view('superadmin/approve_builder', $data);
}
// Method for uploading builder, project, and documents to staging
public function uploadStagingBuilder() {
    // Fetch the builder data with associated projects, cities, and states
    $builder_data = $this->BuilderModel->getPendingBuildersWithDetails(); 
    
    // Check if data is being fetched correctly
    if ($builder_data) {
        $data['builder_data'] = $builder_data; // Pass the data to the view
    } else {
        $data['builder_data'] = []; // No data found
    }

    // Fetch states for the dropdown
    $data['states'] = $this->BuilderModel->getStates();
    
    // Load the view with the data
    $this->load->view('superadmin/upload_staging_builder', $data);
}



// Method to approve builders
public function approveBuilders() {
    $builders = $this->BuilderModel->get_all_pending_builders();
    foreach ($builders as $builder) {
        $builder->projects = $this->BuilderModel->getPendingProjectsByBuilder($builder->id);
        foreach ($builder->projects as $project) {
            $project->documents = $this->BuilderModel->getPendingDocumentsByProject($project->id);
        }
    }

    $data['builder_data'] = $builders;
    $this->load->view('superadmin/approve_builders', $data);
}

public function approveBuilder($builder_id) {
    $builder = $this->BuilderModel->getPendingBuilderById($builder_id);
    $projects = $this->BuilderModel->getPendingProjectsByBuilder($builder_id);

    // Move builder
    $new_builder_id = $this->BuilderModel->insertBuilder([
        'name' => $builder->name,
        'cid' => $builder->cid
    ]);

    foreach ($projects as $project) {
        // Move project
        $new_project_id = $this->BuilderModel->insertProject([
            'builder_id' => $new_builder_id,
            'name' => $project->name
        ]);

        $documents = $this->BuilderModel->getPendingDocumentsByProject($project->id);
        foreach ($documents as $doc) {
            $this->BuilderModel->insertDocument([
                'project_id' => $new_project_id,
                'name' => $doc->name,
                'file_path' => $doc->file_path
            ]);
        }
    }

    // Clean up staging
    $this->BuilderModel->deletePendingData($builder_id);

    $this->session->set_flashdata('success', 'Builder approved successfully.');
    redirect('admin/approve_builders');
}


public function rejectBuilder($builder_id) {
    // Reject Builder - just delete from pending tables
    $this->BuilderModel->deletePendingBuilder($builder_id);
    $this->BuilderModel->deletePendingProjectsByBuilder($builder_id);

    $this->session->set_flashdata('error', 'Builder Rejected!');
    redirect('admin/approve_builders');
}

    // AJAX method for fetching cities by state
    public function get_cities() {
        $state_id = $this->input->get('state_id');
        $cities = $this->CityModel->getCitiesByState($state_id);

        if ($cities) {
            echo json_encode(['status' => 'success', 'cities' => $cities]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No cities found']);
        }
    }
    public function builder_list() {
        $builders = $this->Builder_model->get_all_builders(); // Create this method
        foreach ($builders as $builder) {
            $builder->state_name = $this->Builder_model->get_state_name($builder->sid);
            $builder->city_name = $this->Builder_model->get_city_name($builder->cid);
            $builder->projects = $this->Builder_model->get_projects_by_builder($builder->id);
    
            foreach ($builder->projects as $project) {
                $project->documents = $this->Builder_model->get_documents_by_project($project->id);
            }
        }
    
        $data['builder_data'] = $builders;
        $data['states'] = $this->Builder_model->get_states();
        $this->load->view('admin/builder_list', $data);
    }
    public function delete($builder_id) {
        if (is_numeric($builder_id)) {
            // Call the model to delete the builder and its associated projects/documents
            $this->Builder_model->delete_builder($builder_id);
            
            // Set a flash message for success
            $this->session->set_flashdata('message', 'Builder deleted successfully.');
            redirect('admin/builders');  // Redirect to builder list after deletion
        } else {
            // If the builder_id is invalid, show an error
            show_error('Invalid builder ID.');
        }
    }
    public function edit($builder_id) {
        // Load required models
        $this->load->model('Builder_model');
        $this->load->model('Builder_model');
        
        // Fetch builder data
        $builder = $this->Builder_model->get_builder_by_id($builder_id);
    
        if ($builder) {
            // Fetch projects related to this builder (optional)
            $projects = $this->Builder_model->get_projects_by_builder($builder_id);
    
            // Prepare data for the view
            $data = [
                'builder' => $builder,
                'projects' => $projects // This passes the projects to the view
            ];
    
            // Load the view with builder data
            $this->load->view('superadmin/edit_builder', $data);
        } else {
            // If builder not found, redirect or show error
            show_404();
        }
    }
    
    public function update($id) {
        $builder_name = $this->input->post('builder_name');
        $city_id = $this->input->post('city_name'); // assuming city_name is city ID (cid)
        $project_name = $this->input->post('project_name');
    
        // 1. Update builder table
        $this->Builder_model->update_builder($id, $builder_name, $city_id);
    
        // 2. Update project name
        $this->Builder_model->update_project($id, $project_name);
    
        redirect('admin/builders'); // or wherever you want
    }
    
    public function download_document($document_id)
    {
        // Fetch the document data from the Document model
        $document = $this->Document_model->get_document_by_id($document_id);

        // If the document exists
        if ($document) {
            $file_path = 'uploads/' . $document->name;  // Adjust the path as needed

            // Check if the file exists on the server
            if (file_exists($file_path)) {
                // Load the download helper to facilitate file download
                $this->load->helper('download');
                force_download($file_path, NULL);
            } else {
                // File not found, show 404 error
                show_404();
            }
        } else {
            // Document not found, show 404 error
            show_404();
        }
    }
    
    
    
    
    // $this->load->view('superadmin/edit_builder', $data);
    
    
}
