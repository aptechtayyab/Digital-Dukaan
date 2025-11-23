<?php
include("../db.php");
$idToBeDeleted = $_GET["q"];

$res = mysqli_query($con, "DELETE FROM users WHERE id = $idToBeDeleted");
if ($res) {
    header("Location: allusers.php?msg=User Deleted Successfully&type=success");

} else {
    header("Location: allusers.php?msg=Something Went Wrong!&type=danger");

}
?>