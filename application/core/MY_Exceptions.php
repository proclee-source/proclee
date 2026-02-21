<?php
class MY_Exceptions extends CI_Exceptions {
    public function show_404($page = '', $log_error = TRUE)
    {
        // Always send a real 404 header
        set_status_header(404);
        echo '404 Page Not Found: '.$page;
        exit;
    }
}
