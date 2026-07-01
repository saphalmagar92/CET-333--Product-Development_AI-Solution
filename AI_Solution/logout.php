<?php
session_start();
session_destroy(); // Clears the session
header("Location: login.php");
exit;
?>