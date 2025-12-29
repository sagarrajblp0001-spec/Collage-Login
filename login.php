<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){

            // ✅ Only user name session
            $_SESSION['name'] = $row['fullname'];

            // ✅ Direct student dashboard
            header("Location: student_dashboard.php");
            exit;

        }else{
            echo "
            <script>
            alert('Wrong Password!');
            window.location.href='login.html';
            </script>
            ";
        }

    }else{
        echo "
        <script>
        alert('User Not Found!');
        window.location.href='login.html';
        </script>
        ";
    }
}
?>

