<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whatsapp_lib {

    private $phone_number_id = "831979243323488"; // your phone number ID
    private $access_token = "EAFc8X51nF58BPfFR9tqCqDD7JtSMGFSh3jQOmNFZCNZCb8GNwMZBfJ8DL39341gPAWvyRGdVymnjOMwuYVkijREtRc7rfS1sKpuhfi8oXVRIgKBGujbPzJLY5E6o7g5hf6i4c42cofeYNVMHHzyP99qmZCReuIqavgH5FAu5dvl4g3EvEZCjVShwIIQB9oWIUOO1UiZBAqwkwsm4QZAa8KGZCZA7x2GfaRMs66upaIRAXCpLs9y7tjLq9rtYBowZDZD";  // your access token

    /**
     * Send WhatsApp message (text or template)
     * @param string $mobile - number with country code (e.g., 919876543210)
     * @param string|array $message - string for text, array for template
     * @param string $type - 'text' or 'template'
     */
    public function send_message($mobile, $message, $type = 'text') {
        $url = "https://graph.facebook.com/v22.0/{$this->phone_number_id}/messages";

        if($type == 'text'){
            $data = [
                "messaging_product" => "whatsapp",
                "to" => $mobile,
                "type" => "text",
                "text" => ["body" => $message]
            ];
        } else if($type == 'template'){
            $data = [
                "messaging_product" => "whatsapp",
                "to" => $mobile,
                "type" => "template",
                "template" => $message // array with 'name' and 'language' (and optional components)
            ];
        } else {
            return false;
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$this->access_token}",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $resp_data = json_decode($response, true);
        log_message('info', "WhatsApp API response for $mobile: " . print_r($resp_data, true));

        if ($httpcode != 200 || isset($resp_data['error'])) {
            log_message('error', "WhatsApp API error: " . print_r($resp_data['error'] ?? $resp_data, true));
            return false;
        }

        return true;
    }
}
?>
