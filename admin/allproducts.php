<?php include("includes/header.php");

include("../db.php");

$productsData = mysqli_query($con, "SELECT p.id,p.name,p.price,p.image,p.stock,p.description,c.name as 'categoryname' from products p INNER JOIN categories c on p.category_id = c.id;")
    ?>
<!-- Begin Page Content -->
<div class="container-fluid">
    <?php if (isset($_GET["msg"]) && isset($_GET["type"])) { ?>
        <div class="alert alert-<?php echo $_GET["type"] ?> alert-dismissible fade show" role="alert">
            <?php echo $_GET["msg"] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

    <?php } ?>
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h1 fw-bold text-primary mb-2">All Registered Products</h1>
        <a href="addproduct.php" class="btn btn-primary">Add New Product</a>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php foreach ($productsData as $product) { ?>
                            <tr>

                                <td><?php echo $product["id"] ?></td>
                                <td><?php echo $product["name"] ?></td>
                                <td><?php echo $product["categoryname"] ?></td>
                                <td><?php echo $product["price"] ?></td>
                                <td>
                                    <img width="100" src="productimages/<?php echo $product["image"] ?>" alt="">
                                </td>
                                <td><?php echo $product["stock"] ?></td>
                                <td><?php echo $product["description"] ?></td>

                                <td>
                                    <a href="updateproduct.php?q=<?php echo $product["id"] ?>" class="btn btn-warning my-1"><i
                                            class="fa-regular fa-pen-to-square"></i></a>


                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal<?php echo $product["id"] ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>


                                    <div class="modal fade" id="exampleModal<?php echo $product["id"] ?>" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content modal-centered">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Are you sure you
                                                        want to delete this Product?</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <a href="deleteproduct.php?q=<?php echo $product["id"] ?>"
                                                        class="btn btn-danger">Confirm Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
<?php include("includes/footer.php") ?>