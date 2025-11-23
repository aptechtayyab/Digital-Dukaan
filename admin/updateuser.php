<?php
include("../db.php");

$rolesData = mysqli_query($con, "SELECT * FROM roles");

$idToBeUpdated = $_GET["q"];
$userData = mysqli_query($con, "SELECT * FROM users where id = $idToBeUpdated");
$userData = mysqli_fetch_assoc($userData);



if (isset($_POST["updatebtn"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $roleid = $_POST["roleid"];
    $res = mysqli_query($con, "UPDATE `users` SET `role_id`=$roleid,`name`='$name',`email`='$email' WHERE id = $idToBeUpdated");
    if ($res) {
        header("Location: allusers.php?msg=User Updated Successfully&type=success");

    } else {
        header("Location: updateuser.php?msg=Something went wrong&type=danger");

    }
}
?>
<?php include("includes/header.php") ?>
<div class="container">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h1 class="m-0 font-weight-bold text-primary">Update User</h1>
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
                    <input type="text" class="form-control" id="registerName" name="name" placeholder="Full Name"
                        required value="<?php echo $userData["name"] ?>">
                    <label for="registerName">Full Name</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="registerEmail" name="email" placeholder="Email"
                        required value="<?php echo $userData["email"] ?>">
                    <label for="registerEmail">Email address</label>
                </div>

                <div class="form-group mb-3">
                    <label for="">Role:</label>
                    <select name="roleid" class="form-select">
                        <option value="" disabled>-- SELECT ROLE BELOW</option>
                        <?php foreach ($rolesData as $role) { ?>
                            <option <?php if ($userData["role_id"] == $role["id"])
                                echo "selected" ?>
                                    value="<?php echo $role["id"] ?>"><?php echo $role["name"] ?></option>
                        <?php } ?>
                    </select>
                </div>


                <input type="submit" name="updatebtn" class="btn btn-primary" value="Update User">

            </form>
        </div>
    </div>

</div>
<?php include("includes/footer.php") ?>