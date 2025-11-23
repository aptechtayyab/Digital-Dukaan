<?php

session_start();
if (!isset($_SESSION["username"]) || $_SESSION["roleid"] == 1) {
    header("Location: login.php");
    exit();
}
?>