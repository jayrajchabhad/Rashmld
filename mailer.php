<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

function sendActivationEmail($userEmail, $userName, $token) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jchabhad7@gmail.com'; 
        $mail->Password   = 'amff qncr kvku elkj'; // Your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom('jchabhad7@gmail.com', 'Rashmld Jewellery');
        $mail->addAddress($userEmail, $userName);

        // Content
        $activationLink = "http://localhost/Phoprojject/verify.php?token=" . $token;
        
       $mail->isHTML(true);
        $mail->Subject = 'Activate Your Account - Rashmld Jewellery';
        
        $mail->Body = "
        <div style='background-color: #f4f4f4; padding: 20px; font-family: Arial, sans-serif;'>
            <div style='max-width: 500px; margin: 0 auto; background: #ffffff; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                <div style='background: #0b1c2d; padding: 25px; text-align: center;'>
                    <h1 style='color: #d4af37; margin: 0; font-size: 24px; letter-spacing: 1px;'>RASHMLD JEWELLERY</h1>
                </div>
                
                <div style='padding: 30px; text-align: center;'>
                    <h2 style='color: #333; margin-bottom: 10px;'>Welcome, $userName!</h2>
                    <p style='color: #666; font-size: 16px; line-height: 1.5;'>
                        Thank you for joining us. To complete your registration and start shopping for exquisite jewellery, please activate your account.
                    </p>
                    
                    <div style='margin: 30px 0;'>
                        <a href='$activationLink' style='background: #d4af37; color: #0b1c2d; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 18px; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>
                            Activate Account
                        </a>
                    </div>
                    
                    <p style='color: #999; font-size: 13px;'>
                        If the button above doesn't work, copy and paste this link into your browser:<br>
                        <span style='color: #d4af37; word-break: break-all;'>$activationLink</span>
                    </p>
                </div>
                
                <div style='background: #f1f1f1; padding: 15px; text-align: center; color: #888; font-size: 12px;'>
                    &copy; " . date('Y') . " Rashmld Jewellery. All rights reserved. <br>
                    You are receiving this because you registered at Rashmld Jewellery.
                </div>
            </div>
        </div>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>