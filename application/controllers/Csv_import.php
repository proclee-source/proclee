<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Csv_import extends CI_Controller {
 
 public function __construct()
 {
  parent::__construct();
  
  $this->load->library('csvimport');
  $this->load->model('mainmodel');
 }


    // RERA CSV start
    public function import_csv_rera()
    {
       
        // Load PHPExcel library
        require_once APPPATH.'/third_party/PHPExcel-1.8/Classes/PHPExcel.php';

        // Retrieve uploaded file

        $file = $_FILES['csv_file']['tmp_name'];

        // Read Excel file

        $excel = PHPExcel_IOFactory::load($file);

        $worksheet = $excel->getActiveSheet();

        // Loop through rows and insert data into database

        $highestRow = $worksheet->getHighestRow();
        $total_row_insert= $highestRow-1;

        for ($row = 2; $row <= $highestRow; $row++) {

            $data = array(

                //'id' => $worksheet->getCellByColumnAndRow(0, $row)->getValue(),
                'plot_no' => $worksheet->getCellByColumnAndRow(1, $row)->getValue(),
                'khasra_no' => $worksheet->getCellByColumnAndRow(2, $row)->getValue(),
                'colony_name' => $worksheet->getCellByColumnAndRow(3, $row)->getValue(),
                'town' => $worksheet->getCellByColumnAndRow(4, $row)->getValue(),
                'tehsil' => $worksheet->getCellByColumnAndRow(5, $row)->getValue(),
                'district' => $worksheet->getCellByColumnAndRow(6, $row)->getValue(),
                'state_id' => $worksheet->getCellByColumnAndRow(7, $row)->getValue(),
                'city_id' => $worksheet->getCellByColumnAndRow(8, $row)->getValue(),
                'name' => $worksheet->getCellByColumnAndRow(9, $row)->getValue(),
                'address' => $worksheet->getCellByColumnAndRow(10, $row)->getValue(),
                'rera_regno' => $worksheet->getCellByColumnAndRow(11, $row)->getValue(),
                'pn_img' => $worksheet->getCellByColumnAndRow(12, $row)->getValue(),
                'pn_status' => $worksheet->getCellByColumnAndRow(13, $row)->getValue(),
                'add_date' => $worksheet->getCellByColumnAndRow(14, $row)->getValue(),
                'delete_status' => $worksheet->getCellByColumnAndRow(15, $row)->getValue(),
                'type_of_project' => $worksheet->getCellByColumnAndRow(16, $row)->getValue(),
                'total' => $worksheet->getCellByColumnAndRow(17, $row)->getValue(),
                'path' => $worksheet->getCellByColumnAndRow(18, $row)->getValue(),

                // Add more columns as needed

            );

            $this->db->insert('tbl_rera', $data);

        }
        // Show success message

        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> Total '.$total_row_insert.'  RERA CSV Data Imported Successfully...!</div>');

        echo "Data uploaded successfully.";

    }
    public function download_rera_empty_record()
    {
      
      $res_type = $this->uri->segment(3);
      if ($res_type==1) {
        //print_r('download'); exit;
        
        $date = date('d_m_y_his');  
        
        $file_name = 'server_tbl_rera_'.$date.'.csv'; 

        $csv_data = $this->Mainmodel->downloadCSVData('tbl_rera');
        
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$file_name"); 
        header("Content-Type: application/csv;");
        
        $file = fopen('php://output', 'w');
        $header = array("id", "plot_no", "khasra_no", "colony_name", "town", "tehsil", "district", "state_id", "city_id", "name", "address", "rera_regno", "pn_img", "pn_status", "add_date", "delete_status", "type_of_project", "total", "path");
       
        fputcsv($file, $header);
        
        $fno=0;

        foreach ($csv_data as $value)
        {  

            $fulldata = array($value['id'], $value['plot_no'], $value['khasra_no'],  $value['colony_name'], $value['town'], $value['tehsil'], $value['district'],  $value['state_id'], $value['city_id'],  $value['name'], $value['address'], $value['rera_regno'], $value['pn_img'], $value['pn_status'], $value['add_date'], $value['delete_status'], $value['type_of_project'], $value['total'], $value['path']);
                    
                  
            $fno++;
          fputcsv($file, $fulldata);
          
        }

        fclose($file); 
        exit; 
      } 

      if ($res_type==2) {
        //print_r('empty'); exit;
        $this->db->truncate('tbl_rera');
        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> RERA Table Data Empty Successfully...!</div>');
      }
      //exit; 
      redirect(admin_url() . '/rera/rera');

       
    }
    // RERA CSV end

    //  TNCP start
    public function import_csv_tncp()
    {
        // Load PHPExcel library
        require_once APPPATH.'/third_party/PHPExcel-1.8/Classes/PHPExcel.php';

        // Retrieve uploaded file

        $file = $_FILES['csv_file']['tmp_name'];

        // Read Excel file

        $excel = PHPExcel_IOFactory::load($file);

        $worksheet = $excel->getActiveSheet();

        // Loop through rows and insert data into database

        $highestRow = $worksheet->getHighestRow();
        $total_row_insert= $highestRow-1;

        for ($row = 2; $row <= $highestRow; $row++) {

            $data = array(

                //'id' => $worksheet->getCellByColumnAndRow(0, $row)->getValue(),
                'name' => $worksheet->getCellByColumnAndRow(1, $row)->getValue(),
                'address' => $worksheet->getCellByColumnAndRow(2, $row)->getValue(),
                'p_tittle' => $worksheet->getCellByColumnAndRow(3, $row)->getValue(),
                'architect_name' => $worksheet->getCellByColumnAndRow(4, $row)->getValue(),
                'approval_date' => $worksheet->getCellByColumnAndRow(5, $row)->getValue(),
                'proprietor_name' => $worksheet->getCellByColumnAndRow(6, $row)->getValue(),
                'pn_img' => $worksheet->getCellByColumnAndRow(7, $row)->getValue(),
                'state_id' => $worksheet->getCellByColumnAndRow(8, $row)->getValue(),
                'city_id' => $worksheet->getCellByColumnAndRow(9, $row)->getValue(),
                'pn_status' => $worksheet->getCellByColumnAndRow(10, $row)->getValue(),
                'add_date' => $worksheet->getCellByColumnAndRow(11, $row)->getValue(),
                'delete_status' => $worksheet->getCellByColumnAndRow(12, $row)->getValue(),
                'insertdatetime' => $worksheet->getCellByColumnAndRow(13, $row)->getValue(),
                'plot_no' => $worksheet->getCellByColumnAndRow(14, $row)->getValue(),
                'khasra_no' => $worksheet->getCellByColumnAndRow(15, $row)->getValue(),
                'colony_name' => $worksheet->getCellByColumnAndRow(16, $row)->getValue(),
                'tehsil' => $worksheet->getCellByColumnAndRow(17, $row)->getValue(),
                'district' => $worksheet->getCellByColumnAndRow(18, $row)->getValue(),
                'town' => $worksheet->getCellByColumnAndRow(19, $row)->getValue(),
                'dev_name' => $worksheet->getCellByColumnAndRow(20, $row)->getValue(),
                'total' => $worksheet->getCellByColumnAndRow(21, $row)->getValue(),
                'path' => $worksheet->getCellByColumnAndRow(22, $row)->getValue(),

                // Add more columns as needed

            );

            $this->db->insert('tbl_tncp', $data);

        }
        // Show success message

        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> Total '.$total_row_insert.'  TNCP CSV Data Imported Successfully...!</div>');

        echo "Data uploaded successfully.";

    }
    public function download_tncp_empty_record()
    {
      
      $res_type = $this->uri->segment(3);
      if ($res_type==1) {
        //print_r('download'); exit;
        
        $date = date('d_m_y_his');  
        
        $file_name = 'server_tbl_tncp_'.$date.'.csv'; 

        $csv_data = $this->Mainmodel->downloadCSVData('tbl_tncp');
        
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$file_name"); 
        header("Content-Type: application/csv;");
        
        $file = fopen('php://output', 'w');
        $header = array("id", "name", "address", "p_tittle", "architect_name", "approval_date", "proprietor_name", "pn_img", "state_id", "city_id", "pn_status", "add_date", "delete_status", "insertdatetime", "plot_no", "khasra_no", "colony_name", "tehsil", "district", "town", "dev_name", "total", "path");
       
        fputcsv($file, $header);
        
        $fno=0;

        foreach ($csv_data as $value)
        {  

            $fulldata = array($value['id'], $value['name'], $value['address'],  $value['p_tittle'], $value['architect_name'], $value['approval_date'], $value['proprietor_name'],  $value['pn_img'], $value['state_id'],  $value['city_id'], $value['pn_status'], $value['add_date'], $value['delete_status'], $value['insertdatetime'], $value['plot_no'], $value['khasra_no'], $value['colony_name'], $value['tehsil'], $value['district'], $value['town'], $value['dev_name'], $value['total'], $value['path']);
                    
                  
            $fno++;
          fputcsv($file, $fulldata);
          
        }

        fclose($file); 
        exit; 
      } 

      if ($res_type==2) {
        //print_r('empty'); exit;
        $this->db->truncate('tbl_tncp');
        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> TNCP Table Data Empty Successfully...!</div>');
      }
      //exit; 
      redirect(admin_url() . '/tcp/tcp');

       
    }
    // TNCP end


    // propertycourt start
    public function import_csv_property_courtcase()
    {
        // Load PHPExcel library
        require_once APPPATH.'/third_party/PHPExcel-1.8/Classes/PHPExcel.php';

        // Retrieve uploaded file

        $file = $_FILES['csv_file']['tmp_name'];

        // Read Excel file

        $excel = PHPExcel_IOFactory::load($file);

        $worksheet = $excel->getActiveSheet();

        // Loop through rows and insert data into database

        $highestRow = $worksheet->getHighestRow();
        $total_row_insert= $highestRow-1;

        for ($row = 2; $row <= $highestRow; $row++) {

            $data = array(

                //'id' => $worksheet->getCellByColumnAndRow(0, $row)->getValue(),
                'name' => $worksheet->getCellByColumnAndRow(1, $row)->getValue(),
                'respondant' => $worksheet->getCellByColumnAndRow(2, $row)->getValue(),
                'plot_no' => $worksheet->getCellByColumnAndRow(3, $row)->getValue(),
                'khasra_no' => $worksheet->getCellByColumnAndRow(4, $row)->getValue(),
                'colony_name' => $worksheet->getCellByColumnAndRow(5, $row)->getValue(),
                'town' => $worksheet->getCellByColumnAndRow(6, $row)->getValue(),
                'tehsil' => $worksheet->getCellByColumnAndRow(7, $row)->getValue(),
                'district' => $worksheet->getCellByColumnAndRow(8, $row)->getValue(),
                'state_id' => $worksheet->getCellByColumnAndRow(9, $row)->getValue(),
                'city_id' => $worksheet->getCellByColumnAndRow(10, $row)->getValue(),
                'property_address' => $worksheet->getCellByColumnAndRow(11, $row)->getValue(),
                'case_no' => $worksheet->getCellByColumnAndRow(12, $row)->getValue(),
                'crn_no' => $worksheet->getCellByColumnAndRow(13, $row)->getValue(),
                'case_reg_no' => $worksheet->getCellByColumnAndRow(14, $row)->getValue(),
                'court_name' => $worksheet->getCellByColumnAndRow(15, $row)->getValue(),
                'pn_img' => $worksheet->getCellByColumnAndRow(16, $row)->getValue(),
                'delete_status' => $worksheet->getCellByColumnAndRow(17, $row)->getValue(),
                'pn_status' => $worksheet->getCellByColumnAndRow(18, $row)->getValue(),
                'insertdatetime' => $worksheet->getCellByColumnAndRow(19, $row)->getValue(),
                'updatedattime' => $worksheet->getCellByColumnAndRow(20, $row)->getValue(),
                'path' => $worksheet->getCellByColumnAndRow(21, $row)->getValue(),

                // Add more columns as needed

            );

            $this->db->insert('tbl_property_courtcase', $data);

        }
        // Show success message

        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> Total '.$total_row_insert.'  Property Court Case CSV Data Imported Successfully...!</div>');

        echo "Data uploaded successfully.";

    }
    public function download_property_courtcase_empty_record()
    {
      
      $res_type = $this->uri->segment(3);
      if ($res_type==1) {
        //print_r('download'); exit;
        
        $date = date('d_m_y_his');  
        
        $file_name = 'server_tbl_property_courtcase_'.$date.'.csv'; 

        $csv_data = $this->Mainmodel->downloadCSVData('tbl_property_courtcase');
        
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$file_name"); 
        header("Content-Type: application/csv;");
        
        $file = fopen('php://output', 'w');
        $header = array("id", "name", "respondant", "plot_no", "khasra_no", "colony_name", "town", "tehsil", "district", "state_id", "city_id", "property_address", "case_no", "crn_no", "case_reg_no", "court_name", "pn_img", "delete_status", "pn_status", "insertdatetime", "updatedattime", "path");
       
        fputcsv($file, $header);
        
        $fno=0;

        foreach ($csv_data as $value)
        {  

            $fulldata = array($value['id'], $value['name'], $value['respondant'], $value['plot_no'], $value['khasra_no'], $value['colony_name'],  $value['town'], $value['tehsil'],  $value['district'], $value['state_id'], $value['city_id'], $value['property_address'], $value['case_no'], $value['crn_no'], $value['case_reg_no'], $value['court_name'], $value['pn_img'], $value['delete_status'], $value['pn_status'], $value['insertdatetime'], $value['updatedattime'], $value['path']);
                    
                  
            $fno++;
          fputcsv($file, $fulldata);
          
        }

        fclose($file); 
        exit; 
      } 

      if ($res_type==2) {
        //print_r('empty'); exit;
        $this->db->truncate('tbl_property_courtcase');
        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> Property Court Case Table Data Empty Successfully...!</div>');
      }
      //exit; 
      redirect(admin_url() . '/propertycourt/propertycourt');

       
    }
    // propertycourt end


    // public notice start
    public function import_csv_public_notice()
    {
        // Load PHPExcel library
        require_once APPPATH.'/third_party/PHPExcel-1.8/Classes/PHPExcel.php';

        // Retrieve uploaded file

        $file = $_FILES['csv_file']['tmp_name'];

        // Read Excel file

        $excel = PHPExcel_IOFactory::load($file);

        $worksheet = $excel->getActiveSheet();

        // Loop through rows and insert data into database

        $highestRow = $worksheet->getHighestRow();
        $total_row_insert= $highestRow-1;

        for ($row = 2; $row <= $highestRow; $row++) {

            $data = array(

                //'id' => $worksheet->getCellByColumnAndRow(0, $row)->getValue(),
                'nt_id' => $worksheet->getCellByColumnAndRow(1, $row)->getValue(),
                'name' => $worksheet->getCellByColumnAndRow(2, $row)->getValue(),
                'plot_no' => $worksheet->getCellByColumnAndRow(3, $row)->getValue(),
                'khasra_no' => $worksheet->getCellByColumnAndRow(4, $row)->getValue(),
                'colony_name' => $worksheet->getCellByColumnAndRow(5, $row)->getValue(),
                'town' => $worksheet->getCellByColumnAndRow(6, $row)->getValue(),
                'tehsil' => $worksheet->getCellByColumnAndRow(7, $row)->getValue(),
                'district' => $worksheet->getCellByColumnAndRow(8, $row)->getValue(),
                'purpose' => $worksheet->getCellByColumnAndRow(9, $row)->getValue(),
                'address' => $worksheet->getCellByColumnAndRow(10, $row)->getValue(),
                'news_id' => $worksheet->getCellByColumnAndRow(11, $row)->getValue(),
                'publish_date' => $worksheet->getCellByColumnAndRow(12, $row)->getValue(),
                'pn_img' => $worksheet->getCellByColumnAndRow(13, $row)->getValue(),
                'full_img' => $worksheet->getCellByColumnAndRow(14, $row)->getValue(),
                'state_id' => $worksheet->getCellByColumnAndRow(15, $row)->getValue(),
                'city_id' => $worksheet->getCellByColumnAndRow(16, $row)->getValue(),
                'land_type' => $worksheet->getCellByColumnAndRow(17, $row)->getValue(),
                'advo_name' => $worksheet->getCellByColumnAndRow(18, $row)->getValue(),
                'advo_cno' => $worksheet->getCellByColumnAndRow(19, $row)->getValue(),
                'pn_status' => $worksheet->getCellByColumnAndRow(20, $row)->getValue(),
                'add_date' => $worksheet->getCellByColumnAndRow(21, $row)->getValue(),
                'delete_status' => $worksheet->getCellByColumnAndRow(22, $row)->getValue(),
                'path' => $worksheet->getCellByColumnAndRow(23, $row)->getValue(),

                // Add more columns as needed

            );

            $this->db->insert('tbl_public_notice', $data);

        }
        // Show success message

        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> Total '.$total_row_insert.'  Public Notice Case CSV Data Imported Successfully...!</div>');

        echo "Data uploaded successfully.";

    }
    public function download_public_notice_empty_record()
    {
      
      $res_type = $this->uri->segment(3);
      if ($res_type==1) {
        //print_r('download'); exit;
        
        $date = date('d_m_y_his');  
        
        $file_name = 'server_tbl_public_notice_'.$date.'.csv'; 

        $csv_data = $this->Mainmodel->downloadCSVData('tbl_public_notice');
        
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$file_name"); 
        header("Content-Type: application/csv;");
        
        $file = fopen('php://output', 'w');
        $header = array("id", "nt_id", "name", "plot_no", "khasra_no", "colony_name", "town", "tehsil", "district", "purpose", "address", "news_id", "publish_date", "pn_img", "full_img", "state_id", "city_id", "land_type", "advo_name", "advo_cno", "pn_status", "add_date", "delete_status", "path");
       
        fputcsv($file, $header);
        
        $fno=0;

        foreach ($csv_data as $value)
        {  

            $fulldata = array($value['pn_id'], $value['nt_id'], $value['name'], $value['plot_no'], $value['khasra_no'], $value['colony_name'],  $value['town'], $value['tehsil'],  $value['district'], $value['purpose'], $value['address'], $value['news_id'], $value['publish_date'], $value['pn_img'], $value['full_img'], $value['state_id'], $value['city_id'], $value['land_type'], $value['advo_name'], $value['advo_cno'], $value['pn_status'], $value['add_date'], $value['delete_status'], $value['path']);
                    
                  
            $fno++;
          fputcsv($file, $fulldata);
          
        }

        fclose($file); 
        exit; 
      } 

      if ($res_type==2) {
        //print_r('empty'); exit;
        $this->db->truncate('tbl_public_notice');
        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> Public Notice Table Data Empty Successfully...!</div>');
      }
      //exit; 
      redirect(admin_url() . '/notice/notice');

       
    }
    // public notice end


    // auction start
    public function import_csv_auction_notice()
    {
        // Load PHPExcel library
        require_once APPPATH.'/third_party/PHPExcel-1.8/Classes/PHPExcel.php';

        // Retrieve uploaded file

        $file = $_FILES['csv_file']['tmp_name'];

        // Read Excel file

        $excel = PHPExcel_IOFactory::load($file);

        $worksheet = $excel->getActiveSheet();

        // Loop through rows and insert data into database

        $highestRow = $worksheet->getHighestRow();
        $total_row_insert= $highestRow-1;

        for ($row = 2; $row <= $highestRow; $row++) {

            $data = array(

                //'id' => $worksheet->getCellByColumnAndRow(0, $row)->getValue(),
                'name' => $worksheet->getCellByColumnAndRow(1, $row)->getValue(),
                'address' => $worksheet->getCellByColumnAndRow(2, $row)->getValue(),
                'news_id' => $worksheet->getCellByColumnAndRow(3, $row)->getValue(),
                'state_id' => $worksheet->getCellByColumnAndRow(4, $row)->getValue(),
                'city_id' => $worksheet->getCellByColumnAndRow(5, $row)->getValue(),
                'date_of_notice' => $worksheet->getCellByColumnAndRow(6, $row)->getValue(),
                'boundary_of_notice' => $worksheet->getCellByColumnAndRow(7, $row)->getValue(),
                'reserved_auction_amt' => $worksheet->getCellByColumnAndRow(8, $row)->getValue(),
                'emd_amt' => $worksheet->getCellByColumnAndRow(9, $row)->getValue(),
                'increase_slab' => $worksheet->getCellByColumnAndRow(10, $row)->getValue(),
                'location_of_property' => $worksheet->getCellByColumnAndRow(11, $row)->getValue(),
                'bank_name' => $worksheet->getCellByColumnAndRow(12, $row)->getValue(),
                'bank_acc' => $worksheet->getCellByColumnAndRow(13, $row)->getValue(),
                'bank_email' => $worksheet->getCellByColumnAndRow(14, $row)->getValue(),
                'bank_possession' => $worksheet->getCellByColumnAndRow(15, $row)->getValue(),
                'bank_address' => $worksheet->getCellByColumnAndRow(16, $row)->getValue(),
                'pn_img' => $worksheet->getCellByColumnAndRow(17, $row)->getValue(),
                'full_img' => $worksheet->getCellByColumnAndRow(18, $row)->getValue(),
                'finaldate_auction' => $worksheet->getCellByColumnAndRow(19, $row)->getValue(),
                'delete_status' => $worksheet->getCellByColumnAndRow(20, $row)->getValue(),
                'pn_status' => $worksheet->getCellByColumnAndRow(21, $row)->getValue(),
                'insertdatetime' => $worksheet->getCellByColumnAndRow(22, $row)->getValue(),
                'updatedatetime' => $worksheet->getCellByColumnAndRow(23, $row)->getValue(),
                'plot_no' => $worksheet->getCellByColumnAndRow(24, $row)->getValue(),
                'khasra_no' => $worksheet->getCellByColumnAndRow(25, $row)->getValue(),
                'colony_name' => $worksheet->getCellByColumnAndRow(26, $row)->getValue(),
                'tehsil' => $worksheet->getCellByColumnAndRow(27, $row)->getValue(),
                'district' => $worksheet->getCellByColumnAndRow(28, $row)->getValue(),
                'town' => $worksheet->getCellByColumnAndRow(29, $row)->getValue(),
                'path' => $worksheet->getCellByColumnAndRow(30, $row)->getValue(),

                // Add more columns as needed

            );

            $this->db->insert('tbl_auction_notice', $data);

        }
        // Show success message

        $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success! </strong> Total '.$total_row_insert.'  Auction Notice CSV Data Imported Successfully...!</div>');

        echo "Data uploaded successfully.";

    }
   public function download_auction_notice_empty_record()
{
    $res_type = $this->uri->segment(3);

    if ($res_type == 1) {

        $date = date('d_m_y_his');  
        $file_name = 'server_tbl_auction_notice_'.$date.'.csv'; 

        $csv_data = $this->Mainmodel->downloadCSVData('tbl_auction_notice');

        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$file_name"); 
        header("Content-Type: application/csv;");

        $file = fopen('php://output', 'w');

        // 🆕 Updated CSV Header with 3 new fields
        $header = [
            "id","name","address","news_id","state_id","city_id",
            "date_of_notice","date_of_inspection","date_of_bid","boundary_of_notice",
            "reserved_auction_amt","emd_amt","increase_slab","location_of_property",
            "bank_name","bank_acc","bank_email","bank_possession","bank_address",
            "pn_img","full_img","finaldate_auction","delete_status","pn_status",
            "insertdatetime","updatedatetime","plot_no","khasra_no","colony_name",
            "tehsil","district","town","type_of_property","path","link"
        ];

        fputcsv($file, $header);

        foreach ($csv_data as $value) {

            // 🆕 Ensure new fields are exported
            $fulldata = [
                $value['id'], $value['name'], $value['address'], $value['news_id'], $value['state_id'], $value['city_id'],
                $value['date_of_notice'], $value['date_of_inspection'], $value['date_of_bid'], $value['boundary_of_notice'],
                $value['reserved_auction_amt'], $value['emd_amt'], $value['increase_slab'], $value['location_of_property'],
                $value['bank_name'], $value['bank_acc'], $value['bank_email'], $value['bank_possession'], $value['bank_address'],
                $value['pn_img'], $value['full_img'], $value['finaldate_auction'], $value['delete_status'], $value['pn_status'],
                $value['insertdatetime'], $value['updatedatetime'], $value['plot_no'], $value['khasra_no'], $value['colony_name'],
                $value['tehsil'], $value['district'], $value['town'], $value['type_of_property'], $value['path'], $value['link']
            ];

            fputcsv($file, $fulldata);
        }

        fclose($file);
        exit;
    }

    if ($res_type == 2) {
        $this->db->truncate('tbl_auction_notice');
        $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success!</strong> Auction Notice Table Data Empty Successfully...!</div>');
    }

    redirect(admin_url() . '/auction/auction');
}

 
  
}