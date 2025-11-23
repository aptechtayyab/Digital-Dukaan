<?php
include("../db.php");


$idToBeUpdated = $_GET["q"];
$productData = mysqli_query($con, "SELECT * FROM products where id = $idToBeUpdated");
$productData = mysqli_fetch_assoc($productData);
$categories = mysqli_query($con, "SELECT * FROM categories");

if (isset($_POST["updateprobtn"])) {
    $title = $_POST["title"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $description = $_POST["description"];
    $categoryid = $_POST["categoryid"];

    $productImageInDb = $productData["image"];
    if (!empty($_FILES["productimage"]["name"])) {
        $newImageName = time() . $_FILES["productimage"]["name"];
        $newImageTempName = $_FILES["productimage"]["tmp_name"];
        move_uploaded_file($newImageTempName, "productimages/" . $newImageName);

        $oldImagePath = "productimages/" . $productImageInDb;
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
    } else {
        $newImageName = $productImageInDb;
    }

    $res = mysqli_query($con, "UPDATE `products` SET `category_id`=$categoryid,`name`='$title',`price`=$price,`image`='$newImageName',`stock`=$stock,`description`='$description' WHERE id = $idToBeUpdated");
    if ($res) {
        header("Location: allproducts.php?msg=Product Updated Successfully&type=success");

    } else {
        header("Location: allproducts.php?msg=Something Went Wrong!&type=danger");

    }

}

?>
<?php include("includes/header.php") ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h1 class="m-0 font-weight-bold text-primary">Update Product</h1>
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
                        required value="<?php echo $productData["name"] ?>">
                    <label for="registerName">Product Title</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="registerEmail" name="price" placeholder="Price"
                        required value="<?php echo $productData["price"] ?>">
                    <label for="registerEmail">Product Price</label>
                </div>

                <div class="form-group mb-3">
                    <label for="registerPassword">Product Image:</label>
                    <br>
                    <img style="margin-bottom: 10px; border-radius: 16px;" width="200"
                        src="productimages/<?php echo $productData["image"] ?>" alt="">
                    <input type="file" class="form-control" id="registerPassword" name="productimage">
                </div>
                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="registerPassword" name="stock" placeholder="Password"
                        required value="<?php echo $productData["stock"] ?>">
                    <label for="registerPassword">Stock</label>
                </div>
                <div class="form-floating mb-3">
                    <textarea style="height: 200px;" name="description" id="" class="form-control"
                        name="description"><?php echo $productData["description"] ?></textarea>
                    <label for="registerPassword">Description</label>
                </div>
                <div class="form-group">
                    <label for="">Category:</label>
                    <select name="categoryid" class="form-select">
                        <option value="" selected disabled>-- SELECT CATEGORY --</option>
                        <?php foreach ($categories as $category) { ?>
                            <option <?php if ($productData["category_id"] == $category["id"])
                                echo "selected" ?>
                                    value="<?php echo $category["id"] ?>"><?php echo $category["name"] ?></option>

                        <?php } ?>
                    </select>
                </div>
                <input type="submit" name="updateprobtn" class="btn btn-primary" value="Update Product">

            </form>
        </div>
    </div>

</div>
<?php include("includes/footer.php") ?>