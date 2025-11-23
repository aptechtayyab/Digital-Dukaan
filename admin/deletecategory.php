<?php
include("../db.php");
$idToBeDeleted = $_GET["q"];

$res = mysqli_query($con, "DELETE FROM categories WHERE id = $idToBeDeleted");
if ($res) {
    header("Location: allcategories.php?msg=Category Deleted Successfully&type=success");

} else {
    header("Location: allcategories.php?msg=Something Went Wrong!&type=danger");

}
?> 