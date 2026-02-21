<?php
function csrftoken(){
	$CI =& get_instance();
return "<input type='hidden' name='".$CI->security->get_csrf_token_name()."' value='".$CI->security->get_csrf_hash()."'>";
}
function getablerow($table,$con){	
	$CI =& get_instance();
	return $CI->Mainmodel->getablerow($table,$con);
}

function state_name($id){
	$CI =& get_instance();
	return $CI->Mainmodel->state($id);
}

function news_name($id){
	$CI =& get_instance();
	return $CI->Mainmodel->news($id);
}

function user_name($id){
	$CI =& get_instance();
	return $CI->Mainmodel->user($id);
}

function city_name($id){
	$CI =& get_instance();
	return $CI->Mainmodel->city($id);
}

function getable($table){	
	$CI =& get_instance();
	return $CI->Mainmodel->getable($table);
}
function getallcondition($table,$con){
	$CI =& get_instance();
	return $CI->Mainmodel->getdata($table,$con);
}

function getallcondition1($table,$con){
	$CI =& get_instance();
	return $CI->Mainmodel->getdata($table,$con);
}

function admin_url($url=''){
	return base_url(ADMIN_URL.'/'.$url);
}

//checkslug...
function checkslug($table,$slug)
{
$CI =& get_instance();  	
$CI->db->select('*');
$CI->db->from($table);
$CI->db->where('slug', $slug);
$data = $CI->db->get();
if($data->num_rows()>0) {
return $slug."-".rand(1,999);
}
else
{
return $slug;
}
}
//checkslug...
function rand_otp(){
	return rand(1000,9999);
    //return 9999;
}


function noResultMessageHtml($public_link = null){
   /* $html = '<div class="col-lg-12 col-md-12 m-auto text-center">
    <div class="noticeafterss mt-2">
    <h2 class="text-danger">We couldn’t find a match in our databank. </h2>
    <p><strong>There might be a small typo or spelling error — please check and try again.</strong></p> 
    <p> Still not found? <a href=' . base_url($public_link) . '> Click Here </a> to upload the correct data using our update format to help others too.</p>
    </div>
    </div>';*/

$html  = '<div class="col-lg-8 m-auto">';
$html .= '<div class="noticeafterss text-center p-4 bg-white shadow rounded">';
$html .= '<h2 class="text-danger fw-bold">No Matching Records Found</h2>';
$html .= '<p class="mb-3" >This may be due to a spelling difference or record variation.<br>
<b>Try this:</b></p>';
$html .= '<ul style="display:inline-block;text-align:left;padding-left:20px;list-style-type:disc !important;">
<li>Use partial Plot or Khasra numbers</li>
<li>Check spelling and remove extra spaces</li>
</ul>';
$html .= '<div class="d-flex justify-content-center gap-4 mt-3">';
$html .= '<a class="btn btn-primary" style="padding: 0px 6px;margin-top: -10px;"  onclick="scrollToSearchBox(); return false;" >🔄 Modify Search</a>';
$html .= '<a class="btn btn-primary" style="padding: 0px 6px;margin-top: -10px;"  href=' . base_url($public_link) . '>📤 Submit Missing Details</a>';
$html .= '</div>';
$html .= '<p style="margin-top:4px;">Help us improve our records for future users.</p>';
$html .= '</div>';
$html .= '</div>';

    return $html;
}

if (!function_exists('get_news_cities')) {
    function get_news_cities() {
        $CI = &get_instance();
        $CI->db->select('c.cid, c.name');
        $CI->db->from('tbl_property_news as pn');
        $CI->db->join('tbl_city as c', 'c.cid = pn.city_id');
        $CI->db->where('pn.del_status', 2); 
        $CI->db->group_by('pn.city_id');
        $query = $CI->db->get();
        return $query->result();
    }
}

function formatIndianNumber($num) {
    // Remove existing commas and ensure it's numeric
    $num = preg_replace('/[^0-9]/', '', $num); 
    $len = strlen($num);

    if ($len <= 3) {
        return $num;
    }

    $lastThree = substr($num, -3);
    $rest = substr($num, 0, -3);
    $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);

    return $rest . ',' . $lastThree;
}
?>



