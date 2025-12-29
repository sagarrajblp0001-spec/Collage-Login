<?php
include "db.php";

if(isset($_POST['verify'])){
    $email = $_POST['email'];
    $otp = $_POST['otp'];
    $now = date("Y-m-d H:i:s");

    $check = mysqli_query($conn,"
    SELECT * FROM users 
    WHERE email='$email' 
    AND otp='$otp' 
    AND otp_expires >= '$now'
    ");

    if(mysqli_num_rows($check)==1){
        ?>
        <style>
        body{background:url("bg1.jpg") no-repeat center center/cover;;color:#fff;display:flex;
        justify-content:center;align-items:center;height:100vh;}
        .box{background:url("bg2.jpg") no-repeat center center/cover;;padding:25px;width:320px;}
        input,button{width:100%;padding:10px;margin:8px 0;}
        button{background:orange;border:none;}
        </style>

        <div class="box">
        <h2>Reset Password</h2>
        <form action="reset_password.php" method="POST">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="password" name="newpass" placeholder="New Password" required>
            <button name="reset">Update Password</button>
        </form>
        </div>
        <?php
    }else{
        echo "OTP Invalid or Expired";
    }
}
?>
