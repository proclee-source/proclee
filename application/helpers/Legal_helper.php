<?php
function getleftmenu($m_type=1,$parent_id=0)
{
$CI =&get_instance();
$CI->load->database();
$sql="Select * from tbl_module where m_type >='$m_type' and status='1' and parent_id=$parent_id order by m_order ASC";
//echo $sql;

$q = $CI->db->query($sql);

if($q->num_rows() > 0)
{
	$result = $q->result();
	return $result;
}
return false;
}

function getLegalBio($legal_id)
{
	$CI =&get_instance();
	$CI->load->database();
	$con=array("cat_id"=>$legal_id);	
	$CI->db->select('*');
	$CI->db->from('tbl_legal_service');
	$CI->db->where($con); 
	$query = $CI->db->get();
	return $query->row();
}


function getCategoryCountByUse()
{
	$CI =&get_instance();
	$CI->load->database();
	$con=array("cat_id"=>$legal_id);	
	$CI->db->select('*');
	$CI->db->from('tbl_legal_service');
	$CI->db->where($con); 
	$query = $CI->db->get();
	return $query->row();
}


?>