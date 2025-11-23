<?php
include("../db.php");

if (isset($_POST["addcatbtn"])) {
    $cname = $_POST["categoryname"];
    $res = mysqli_query($con, "INSERT INTO `categories`(`name`) VALUES ('$cname')");
    if ($res) {
        header("Location: allcategories.php?msg=Category Added Successfully&type=success");

    } else {
        header("Location: addcategory.php?msg=Something went wrong&type=danger");

    }
}

?>
<?php include("includes/header.php") ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h1 class="m-0 font-weight-bold text-primary">Add New Category</h1>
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
                    <input type="text" class="form-control" id="registerName" name="categoryname"
                        placeholder="Full Name" required>
                    <label for="registerName">New Category Name</label>
                </div>


                <input type="submit" name="addcatbtn" class="btn btn-primary" value="Add Category">

            </form>
        </div>
    </div>

</div>
<?php include("includes/footer.php") ?>