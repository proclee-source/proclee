<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LandingPages extends CI_Controller {

    public function liveAuction()
    {
        $this->load->view('front/auction_landing_page');
    }

      public function publicNotice()
    {
        $this->load->view('front/public_notice_landing_page');
    }

    public function tncpReraNotice(){

        $this->load->view('front/tncp_rera_landing_page');
    }


    
}
