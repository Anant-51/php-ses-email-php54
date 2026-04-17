<?php

require 'PHPMailer/PHPMailer-5.2-stable/PHPMailerAutoload.php';


require 'vendor/autoload.php'; 

$dotenv = new Dotenv\Dotenv(__DIR__);
$dotenv->load();


function get_ses_smtp_password($awsSecretKey) {
    $message = "SendRawEmail";
    $versionInBytes = chr(0x02); 
    $signatureInBytes = hash_hmac('sha256', $message, $awsSecretKey, true);
    $signatureAndVer = $versionInBytes . $signatureInBytes;
    return base64_encode($signatureAndVer);
}


$smtpUser = $_ENV['AWS_ACCESS_KEY_ID'];
$smtpPass = get_ses_smtp_password($_ENV['AWS_SECRET_ACCESS_KEY']);


$mail = new PHPMailer;

$mail->isSMTP();
$mail->Host       = '127.0.0.1';       
$mail->Port       = 2525;            
$mail->SMTPAuth   = true;
$mail->Username   = $smtpUser;
$mail->Password   = $smtpPass;

$mail->SMTPSecure = false; 
$mail->SMTPAutoTLS = false; 

$mail->setFrom('info@weekly-events.com');
$mail->addAddress('anantkumarsingh5000@gmail.com');

$mail->Subject = 'Hello';
$mail->Body    = 'Hello from AWS SES';


if(!$mail->send()) {
    echo "Mailer Error: " . $mail->ErrorInfo;
} else {
    echo "Message sent successfully!";
}