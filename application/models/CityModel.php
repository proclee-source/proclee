<?php
class CityModel extends CI_Model {

    public function getCityById($cid) {
        return $this->db
                    ->where('cid', $cid)
                    ->where('delete_status', '2')
                    ->get('tbl_city')
                    ->row();
    }
    

    public function getCitiesByState($state_id) {
        return $this->db
                    ->where('st_id', $state_id)
                    ->where('delete_status', '2')
                    ->get('tbl_city')
                    ->result();
    }

    public function getLogs(){
        return $this->db
            ->order_by('id','DESC')
            ->get('tbl_auction_cron_logs')
            ->result_array();
    }


    
}
