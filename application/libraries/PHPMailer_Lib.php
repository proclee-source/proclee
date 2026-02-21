<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class PHPMailer_Lib {
    public function sendmailfun($array = []) {
        require APPPATH . 'third_party/mail/vendor/autoload.php';
        $mail = new PHPMailer(true);

        try {
            ob_start();
            $mail->SMTPDebug = 0; // Set to 2 for debugging, 0 for production
            $mail->Debugoutput = function($str, $level) {
                log_message('debug', "SMTP Debug ($level): $str");
            };

            $mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'indiaproclee@gmail.com';
$mail->Password = 'zfbphydtizyntghw'; // App password, no spaces
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
$mail->setFrom('indiaproclee@gmail.com', 'Proclee');
 // ✅ Must match the Gmail you're logging in with

            $mail->addAddress($array['toid'], $array['name']);
            $mail->isHTML(true);
            $mail->Subject = $array['subject'];
            $mail->Body = $array['message'];
            $mail->AltBody = strip_tags($array['message']); // Improved plain-text

            // Add attachment if provided
            if (!empty($array['attachment'])) {
                $mail->addAttachment($array['attachment']['path'], $array['attachment']['name']);
            }

            $mail->send();
            $debug_output = ob_get_clean();
            log_message('info', 'Email sent successfully to ' . $array['toid'] . '. Debug: ' . $debug_output);
            return true;
        } catch (Exception $e) {
            $debug_output = ob_get_clean();
            $error_message = "Message could not be sent. Mailer Error: {$mail->ErrorInfo} | Exception: {$e->getMessage()} | Debug: {$debug_output}";
            log_message('error', $error_message);
            return $error_message;
        }
    }
}