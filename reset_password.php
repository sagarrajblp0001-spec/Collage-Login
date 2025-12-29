<?php
include "db.php";

if(isset($_POST['reset'])){
    $email = $_POST['email'];
    $pass = password_hash($_POST['newpass'], PASSWORD_DEFAULT);

    mysqli_query($conn,"
    UPDATE users 
    SET password='$pass', otp=NULL, otp_expires=NULL 
    WHERE email='$email'
    ");

    echo "<script>
    alert('Password Reset Successful');
    window.location='login.html';
    </script>";
}
?>



