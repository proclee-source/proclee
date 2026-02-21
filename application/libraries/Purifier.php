<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purifier {
    private $purifier;

    public function __construct() {
        require_once APPPATH . '\libraries\htmlpurifier\library\HTMLPurifier.auto.php';
        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.AllowedElements', 'p,span,strong,b,i,u,a,div,br,table,tr,td,th');
        $config->set('HTML.AllowedAttributes', 'style,href,target');
        $config->set('CSS.AllowedProperties', 'color,background-color,font-size,font-family');
        $this->purifier = new HTMLPurifier($config);
    }

    public function purify($dirty_html) {
        return $this->purifier->purify($dirty_html);
    }
}