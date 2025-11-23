<?php

session_start();
if (!isset($_SESSION["username"]) || $_SESSION["roleid"] == 2) {
    header("Location: ../login.php");
    exit();
}
?>