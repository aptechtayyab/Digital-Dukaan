<?php
include("../db.php");

$categories = mysqli_query($con, "SELECT * FROM categories");

if (isset($_POST["addprobtn"])) {
    $title = $_POST["title"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $description = $_POST["description"];
    $categoryid = $_POST["categoryid"];

    $filename = $_FILES["productimage"]["name"];
    $tmpname = $_FILES["productimage"]["tmp_name"];
    $newfilename = time() . $filename;
    $isMoved = move_uploaded_file($tmpname, "productimages/" . $newfilename);

    if ($isMoved) {
        $res = mysqli_query($con, "INSERT INTO `products`(`category_id`, `name`, `price`, `image`, `stock`, `description`) VALUES ($categoryid,'$title',$price,'$newfilename',$stock,'$description')");
        if ($res) {
            header("Location: allproducts.php?msg=Product Added Successfully&type=success");

        } else {
            header("Location: allproducts.php?msg=Something Went Wrong!&type=danger");

        }
    }
}

?>
<?php include("includes/header.php") ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h1 class="m-0 font-weight-bold text-primary">Add New Product</h1>
            <?php if (isset($_GET["msg"]) && isset($_GET["type"])) { ?>
                <div class="alert alert-<?php echo $_GET["type"] ?> alert-dismissible fade show" role="alert">
                    <?php echo $_GET["msg"] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

            <?php } ?>
        </div>
        <div class="card-body">
            <form id="registerForm" method="POST" class="ecom-form" enctype="multipart/form-data">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="registerName" name="title" placeholder="Product Price"
                        required>
                    <label for="registerName">Product Title</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="registerEmail" name="price" placeholder="Price"
                        required>
                    <label for="registerEmail">Product Price</label>
                </div>

                <div class="form-group mb-3">
                    <label for="registerPassword">Product Image:</label>
                    <input type="file" class="form-control" id="registerPassword" name="productimage" required>
                </div>
                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="registerPassword" name="stock" placeholder="Password"
                        required value="0">
                    <label for="registerPassword">Stock</label>
                </div>
                <div class="form-floating mb-3">
                    <textarea style="height: 200px;" name="description" id="" class="form-control" name="description"></textarea>
                    <label for="registerPassword">Description</label>
                </div>
                <div class="form-group">
                    <label for="">Category:</label>
                    <select name="categoryid" class="form-select">
                        <option value="" selected disabled>-- SELECT CATEGORY --</option>
                        <?php foreach ($categories as $category) { ?>
                            <option value="<?php echo $category["id"] ?>"><?php echo $category["name"] ?></option>

                        <?php } ?>
                    </select>
                </div>
                <input type="submit" name="addprobtn" class="btn btn-primary" value="Add Product">

            </form>
        </div>
    </div>

</div>
<?php include("includes/footer.php") ?>