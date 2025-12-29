<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include "db.php";

if(isset($_POST['send'])){
    $email = $_POST['email'];

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check)==1){

        $otp = rand(100000,999999);
        $expire = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        mysqli_query($conn,"UPDATE users 
        SET otp='$otp', otp_expires='$expire' 
        WHERE email='$email'");
        $get = mysqli_query($conn,"SELECT otp, otp_expires FROM users WHERE email='$email'");
        $row = mysqli_fetch_assoc($get);


        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'sagarrajblp0001@gmail.com';
            $mail->Password = 'Oaphhmjfrvgwoflb';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('sagarrajblp0001@gmail.com', 'College Login ');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body = "
            <h3>Your OTP is:</h3>
            <h2>$otp</h2>
            <p>OTP valid for 5 minutes</p>
            ";

            $mail->send();
            ?>
            <script>
             window.onload = function(){
               alert("Send OTP Successful!");
              };
             </script>

            <style>

            body{background:url("bg1.jpg") no-repeat center center/cover;;color:#fff;display:flex;
            justify-content:center;align-items:center;height:100vh;}
            .box{background:url("bg2.jpg") no-repeat center center/cover;;padding:25px;width:320px;border-radius:10px;}
            input,button{width:100%;padding:10px;margin:8px 0;}
            button{background:orange;border:none;}
            </style>

            <div class="box">
            <h2>Enter OTP</h2>
            <form action="verify_otp.php" method="POST">
                <input type="hidden" name="email" value="<?php echo $email; ?>">
                <input type="text" name="otp" placeholder="Enter OTP" required>
                <button name="verify">Verify OTP</button>
            </form>

            <form action="send_otp.php" method="POST">
                <input type="hidden" name="email" value="<?php echo $email; ?>">
                <button name="send">Resend OTP</button>
            </form>
            </div>

            <?php

        } catch (Exception $e) {
            echo "Mailer Error: " . $mail->ErrorInfo;
        }

    }else{
        echo "Email Not Registered";
    }
}
?>
