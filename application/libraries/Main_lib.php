<?php
class Main_lib{
	function send_sms($mobile, $message,$templateid=""){
		$api_key = "ae65949ecfa9b3b9ed81f028a2417710";
		$contacts = $mobile;
		$from = 'PROCLE';
		$sms_text = urlencode($message);
		$api_url = "http://msg.msgclub.net/rest/services/sendSMS/sendGroupSms?AUTH_KEY=".$api_key."&message=".$sms_text."&senderId=".$from."&routeId=1&mobileNos=".$contacts."&smsContentType=english&entityid=&tmid=&templateid=".$templateid."";
		$response = file_get_contents($api_url);
if ($response === FALSE) {
    log_message('error', "SMS API request failed for $mobile");
    return false;
} else {
    log_message('info', "SMS API response for $mobile: $response");
    return true;
}
		
	}
	
	function send_otp($mobile, $message,$templateid=""){
		$api_key = "ae65949ecfa9b3b9ed81f028a2417710";
		$contacts = $mobile;
		$from = 'PROCLE';
		$sms_text = urlencode($message);
		$api_url = "http://msg.msgclub.net/rest/services/sendSMS/sendGroupSms?AUTH_KEY=".$api_key."&message=".$sms_text."&senderId=".$from."&routeId=8&mobileNos=".$contacts."&smsContentType=english&entityid=&tmid=&templateid=".$templateid."";
		$response = file_get_contents($api_url);
if ($response === FALSE) {
    log_message('error', "SMS API request failed for $mobile");
    return false;
} else {
    log_message('info', "SMS API response for $mobile: $response");
    return true;
}
		
	}
}
?>