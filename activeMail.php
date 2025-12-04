<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);
$receiver=$_GET['email'];

try {
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;        


    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    $mail->Username   = 'mailersid12@gmail.com';
    $mail->Password   = 'uagfithlhaeopiiy'; 


    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
    $mail->Port       = 465;

    $mail->setFrom('mailersid12@gmail.com', 'Mailer');
    $mail->addAddress($receiver, 'Joe User');

    $mail->isHTML(true);
    $mail->Subject = 'Forget Password';
    $mail->Body    = 'Follow this link to active your account 
    <a href="http://localhost/day9/Student_Management_System_HTML/active.php?email='.$receiver.'">Activate Account</a>
    ';


    $mail->send();
    echo 'Message has been sent';

} catch (Exception $e) {
    echo "Message could not be sent. Error: {$mail->ErrorInfo}";
}
