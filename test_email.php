<?php
require_once 'vendor/autoload.php';
require_once 'app/config/email.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;
    
    // For localhost testing
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    
    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress('timothykolawole3037@gmail.com'); // Replace with your email
    
    $mail->isHTML(true);
    $mail->Subject = 'PHPMailer Test from UDUS';
    $mail->Body    = '<h1>✅ Success!</h1><p>PHPMailer is working correctly!</p>';
    
    $mail->send();
    echo '<h2 style="color: green;">✅ Email sent successfully!</h2>';
    echo '<p>Check your inbox (and spam folder)</p>';
    
} catch (Exception $e) {
    echo '<h2 style="color: red;">❌ Email failed!</h2>';
    echo '<p>Error: ' . $mail->ErrorInfo . '</p>';
    echo '<p><strong>Check:</strong></p>';
    echo '<ul>';
    echo '<li>Did you replace SMTP_USERNAME and SMTP_PASSWORD in email.php?</li>';
    echo '</ul>';
}
?>