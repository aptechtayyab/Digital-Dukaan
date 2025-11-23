<?php
include("../db.php");
$idToBeDeleted = $_GET["q"];

$productImage = mysqli_query($con, "SELECT image from products where id = $idToBeDeleted");
$productImage = mysqli_fetch_assoc($productImage);

$imagepath = "productimages/" . $productImage["image"];
if (file_exists($imagepath)) {
    $isDeleted = unlink($imagepath);
    if ($isDeleted) {
        $res = mysqli_query($con, "DELETE FROM products WHERE id = $idToBeDeleted");
        if ($res) {
            header("Location: allproducts.php?msg=Product Deleted Successfully&type=success");

        } else {
            header("Location: allproducts.php?msg=Something Went Wrong!&type=danger");

        }
    } else {
        header("Location: allproducts.php?msg=Something Went Wrong!&type=danger");

    }
} else {
    header("Location: allproducts.php?msg=Something Went Wrong!&type=danger");

}
?>