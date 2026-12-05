<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

function sendResetCode($toEmail, $code) {
    $mail = new PHPMailer(true);

    try {
        //SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'edulearn.reset@gmail.com';         
        $mail->Password   = 'slzx kyex lxoj jbmu';    
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        //Sender & recipient
        $mail->setFrom('yourgmail@gmail.com', 'EduLearn Support');
        $mail->addAddress($toEmail);

        //Content
        $mail->isHTML(true);
        $mail->Subject = 'Your EduLearn password reset code';
        $mail->Body    = 'Your password reset code is: <b>' . $code . '</b><br>This code expires in 10 minutes.';
        $mail->AltBody = 'Your password reset code is: ' . $code . ' (expires in 10 minutes)';

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}