<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>


<?php include'dashboard.php';?>
<a href="logout.php">Logout</a>
