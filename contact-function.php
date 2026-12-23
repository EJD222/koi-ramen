<?php

require 'vendor/autoload.php';
Dotenv\Dotenv::createImmutable(__DIR__)->load();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$subject = $_POST['subject'];

//$messagecontent ="<b>From:</b> ". $name . "<br><b>Email:</b> " . $email . "<br><b>Message:</b><br>" . $message;
$messagecontent = $message;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();                                           
    $mail->Host       = 'sandbox.smtp.mailtrap.io';                 
    $mail->SMTPAuth   = true;     
    $mail->Port       = 2525;                                     
    $mail->Username   = $_ENV['MAIL_USERNAME'];                  
    $mail->Password   = $_ENV['MAIL_PASSWORD'];                            

    $mail->setFrom($email, $name);
    $mail->addAddress('KoiRamen@ramen.net', 'Koi Ramen');

    //$mail->isHTML(true);  

    $mail->Subject = $subject;
    $mail->Body    = $messagecontent;
    
    $mail->send();
    header("Location: contact-us-message.php");
    exit;
} catch (Exception $e) {
   // echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}



