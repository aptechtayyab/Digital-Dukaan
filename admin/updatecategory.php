<?php
include("../db.php");


$idToBeUpdated = $_GET["q"];
$category = mysqli_query($con,"SELECT * FROM categories");
$category = mysqli_fetch_assoc($category);
if (isset($_POST["updatecatbtn"])) {
    $cname = $_POST["categoryname"];
    $res = mysqli_query($con, "UPDATE `categories` SET `name`='$cname' WHERE id = $idToBeUpdated");
    if ($res) {
        header("Location: allcategories.php?msg=Category Updated Successfully&type=success");

    } else {
        header("Location: addcategory.php?msg=Something went wrong&type=danger");

    }
}

?>
<?php include("includes/header.php") ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h1 class="m-0 font-weight-bold text-primary">Update Category</h1>
            <?php if (isset($_GET["msg"]) && isset($_GET["type"])) { ?>
                <div class="alert alert-<?php echo $_GET["type"] ?> alert-dismissible fade show" role="alert">
                    <?php echo $_GET["msg"] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

            <?php } ?>
        </div>
        <div class="card-body">
            <form id="registerForm" method="POST" class="ecom-form">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" value="<?php echo $category["name"]?>" id="registerName" name="categoryname"
                        placeholder="Full Name" required>
                    <label for="registerName">New Category Name</label>
                </div>


                <input type="submit" name="updatecatbtn" class="btn btn-primary" value="Update Category">

            </form>
        </div>
    </div>

</div>
<?php include("includes/footer.php") ?>