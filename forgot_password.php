<?php
include "db.php";

if(isset($_POST['check'])){
    $email = $_POST['email'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1){
        ?>
        <form action="reset_password.php" method="POST">
            <h2>Reset Password</h2>
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="password" name="newpass" placeholder="New Password" required>
            <button name="reset">Update Password</button>
        </form>
        <?php
    }else{
        echo "Email Not Found";
    }
}
?>
