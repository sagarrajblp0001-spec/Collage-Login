<?php
session_start();

if(!isset($_SESSION['name'])){
    header("Location: login.html");
    exit();
}

$name = $_SESSION['name'];
?>

<script>
window.onload = function () {
    alert("WELCOME STUDENT: <?php echo addslashes($name); ?>");
};
</script>

<a href="logout.php">Logout</a>


