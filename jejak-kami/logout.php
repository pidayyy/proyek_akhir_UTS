<?php
session_start();
session_destroy();
header("location:login.php");
?>
<a href="logout.php">Logout</a>