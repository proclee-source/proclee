<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ed_list extends CI_Controller 
{
    public function __construct()
    {
        parent::__construct();
        // Check authentication like Auction controller
        if (!$this->session->userdata('superid')) {
            redirect(base_url());
        }
        $this->load->model('Mainmodel');
        $this->load->helper(['form', 'url']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['edlists'] = $this->Mainmodel->getdata('tbl_ed_list'); 
        $this->load->view('superadmin/edlist/list', $data);
    }

   public function add() 
{
    // Get all cities and states
    $data['cities'] = $this->Mainmodel->getCity();
    $data['states'] = $this->Mainmodel->getmytable('tbl_state'); // This gets all states
    $this->load->view('superadmin/edlist/ed-add', $data);
}

    public function add_post()
    {
        $this->form_validation->set_rules('pao_no', 'PAO No', 'required|trim');
        $this->form_validation->set_rules('date', 'Date', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $data['cities'] = $this->Mainmodel->getCity();
            $data['states'] = $this->Mainmodel->getmytable('tbl_state');
            $this->load->view('superadmin/edlist/ed-add', $data);
            return;
        }

        $data = [
            'pao_no' => $this->input->post('pao_no'),
            'date' => $this->input->post('date'),
            'address' => $this->input->post('address'),
            'colony_name' => $this->input->post('colony_name'),
            'plot_no' => $this->input->post('plot_no'),
            'khasra_no' => $this->input->post('khasra_no'),
            'town' => $this->input->post('town'),
            'tehsil' => $this->input->post('tehsil'),
            'city_id' => $this->input->post('city_id'),
            'zone' => $this->input->post('zone'),
            'state_id' => $this->input->post('state_id'),
            'district' => $this->input->post('district'),
            // 'created_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->Mainmodel->insertdata('tbl_ed_list', $data);
        if($result) {
            $this->session->set_flashdata('success', 'Record added successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to add record');
        }
        redirect(ADMIN_URL.'/ed-list');
    }

   public function edit($id)
{
    $data['ed'] = $this->Mainmodel->getEdById($id);
    if(!$data['ed']) {
        show_404();
        return;
    }
    // Get all cities and states
    $data['cities'] = $this->Mainmodel->getCity();
    $data['states'] = $this->Mainmodel->getmytable('tbl_state');
    $this->load->view('superadmin/edlist/ed-edit', $data);
}

    public function edit_post($id)
    {
        $this->form_validation->set_rules('pao_no', 'PAO No', 'required|trim');
        $this->form_validation->set_rules('date', 'Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['ed'] = $this->Mainmodel->getEdById($id);
            $this->load->view('superadmin/edlist/ed-edit', $data);
            return;
        }

        $data = [
            'pao_no' => $this->input->post('pao_no'),
            'date' => $this->input->post('date'), 
            'address' => $this->input->post('address'),
            'colony_name' => $this->input->post('colony_name'),
            'plot_no' => $this->input->post('plot_no'),
            'khasra_no' => $this->input->post('khasra_no'),
            'town' => $this->input->post('town'),
            'tehsil' => $this->input->post('tehsil'),
            'city_id' => $this->input->post('city_id'),
            'zone' => $this->input->post('zone'),
            'state_id' => $this->input->post('state_id'),
            'district' => $this->input->post('district'),
            // 'updated_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->Mainmodel->updatedata('tbl_ed_list', ['id' => $id], $data);
        if($result) {
            $this->session->set_flashdata('success', 'Record updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to update record');
        }
        redirect(ADMIN_URL.'/ed-list');
    }

    public function delete($id)
    {
        $result = $this->Mainmodel->deletedata('tbl_ed_list', ['id' => $id]);
        if($result) {
            $this->session->set_flashdata('success', 'Record deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete record');
        }
        redirect(ADMIN_URL.'/ed-list');
    }

    public function download_template()
    {
        // CSV Header fields
        $fields = array(
            'pao_no', 'date', 'address', 'colony_name', 'plot_no',
            'khasra_no', 'town', 'tehsil', 'city_id', 'zone',
            'state_id', 'district'
        );

        // Create CSV content
        $output = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="ed_list_template.csv"');
        fputcsv($output, $fields);
        fclose($output);
    }

    public function export()
    {
        $records = $this->Mainmodel->getdata('tbl_ed_list');
        
        // Create CSV content
        $output = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="ed_list_export.csv"');
        
        // Add headers
        $headers = array(
            'pao_no', 'date', 'address', 'colony_name', 'plot_no',
            'khasra_no', 'town', 'tehsil', 'city_id', 'zone',
            'state_id', 'district'
        );
        fputcsv($output, $headers);
        
        // Add data rows
        foreach ($records as $record) {
            $row = array(
                $record->pao_no,
                $record->date,
                $record->address,
                $record->colony_name,
                $record->plot_no,
                $record->khasra_no,
                $record->town,
                $record->tehsil,
                $record->city_id,
                $record->zone,
                $record->state_id,
                $record->district
            );
            fputcsv($output, $row);
        }
        fclose($output);
    }

    public function import()
    {
        if (!$_FILES['csv_file']['name']) {
            $this->session->set_flashdata('error', 'Please select a CSV file');
            redirect(ADMIN_URL.'/ed-list');
        }

        if ($_FILES['csv_file']['error'] > 0) {
            $this->session->set_flashdata('error', 'Error uploading file');
            redirect(ADMIN_URL.'/ed-list');
        }

        $file = $_FILES['csv_file']['tmp_name'];
        if (($handle = fopen($file, "r")) !== FALSE) {
            // Skip header row
            fgetcsv($handle);
            
            $success_count = 0;
            $error_count = 0;

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $record = array(
                    'pao_no' => $data[0],
                    'date' => $data[1],
                    'address' => $data[2],
                    'colony_name' => $data[3],
                    'plot_no' => $data[4],
                    'khasra_no' => $data[5],
                    'town' => $data[6],
                    'tehsil' => $data[7],
                    'city_id' => $data[8],
                    'zone' => $data[9],
                    'state_id' => $data[10],
                    // 'district' => $data[11]
                );

                if ($this->Mainmodel->insertdata('tbl_ed_list', $record)) {
                    $success_count++;
                } else {
                    $error_count++;
                }
            }
            fclose($handle);

            $this->session->set_flashdata('success', "Import completed: $success_count records added, $error_count failed");
        } else {
            $this->session->set_flashdata('error', 'Error reading CSV file');
        }
        
        redirect(ADMIN_URL.'/ed-list');
    }
}