<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StateModel extends CI_Model {

    // Get all states from the state table
    public function getStates() {
        return $this->db->get('tbl_state')->result(); // Assuming your table is 'states'
    }
}
