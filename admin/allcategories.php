<?php include("includes/header.php");

include("../db.php");

$categories = mysqli_query($con, "SELECT * FROM categories")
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
        <h1 class="h1 fw-bold text-primary mb-2">All Categories</h1>
        <a href="addcategory.php" class="btn btn-primary">Add New Category</a>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Category Id</th>
                            <th>Category Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Category Id</th>
                            <th>Category Name</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php foreach ($categories as $category) { ?>
                            <tr>

                                <td><?php echo $category["id"] ?></td>
                                <td><?php echo $category["name"] ?></td>
                                <td>
                                    <a href="updatecategory.php?q=<?php echo $category["id"] ?>" class="btn btn-warning"><i
                                            class="fa-regular fa-pen-to-square"></i></a>
                                  

                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal<?php echo $category["id"]?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>


                                    <div class="modal fade" id="exampleModal<?php echo $category["id"]?>" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content modal-centered">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Are you sure you want to delete this category?</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                     <a href="deletecategory.php?q=<?php echo $category["id"] ?>" class="btn btn-danger">Confirm Delete</a>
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