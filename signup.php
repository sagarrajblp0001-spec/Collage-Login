<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include "db.php";

if(isset($_POST['signup'])){

    $name  = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ✅ Email exists check
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "
        <script>
        alert('Email already registered. Please login!');
        window.location.href='login.html';
        </script>
        ";
        exit();
    }

    // ✅ Insert new user
    $insert = mysqli_query($conn,
        "INSERT INTO users (fullname,email,password)
         VALUES ('$name','$email','$password')"
    );

    if($insert){

        // 📧 Send welcome mail
        $mail = new PHPMailer(true);
        try{
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'sagarrajblp0001@gmail.com';
            $mail->Password = 'Oaphhmjfrvgwoflb';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('sagarrajblp0001@gmail.com','GPK Official Website 2.0');
            $mail->addAddress($email,$name);

            $mail->isHTML(true);
            $mail->Subject = 'College Login';
            $mail->Body = "
                
                <h2>Welcome to GPK Official Website 2.0</h2>
                <h3>Welcome Student: <b>$name</b></h3>
                <p>Your account has been successfully created.</p>
                <p>Thank you for joining us 🎓</p>
            ";
            $mail->send();
        }catch(Exception $e){}

        echo "
        <script>
        alert('Signup Successful! Welcome Student $name');
        window.location.href='login.html';
        </script>
        ";

    }else{
        echo "
        <script>
        alert('Something went wrong. Try again!');
        window.location.href='signup.html';
        </script>
        ";
    }
}
?>
