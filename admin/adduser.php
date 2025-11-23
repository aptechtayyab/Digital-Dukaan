<?php
include("../db.php");

if (isset($_POST["registerbtn"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];

    $emailExistCheck = mysqli_query($con, "SELECT * FROM users where email = '$email'");
    if ($cpassword != $password) {
        header("Location: adduser.php?msg=Password and Confirm Password Doesn't Matched&type=danger");
    } else if (mysqli_num_rows($emailExistCheck) > 0) {
        header("Location: adduser.php?msg=Email Already Exists!&type=danger");

    } else {
        $hashpass = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO `users`( `role_id`, `name`, `email`, `password`) VALUES (2,'$name','$email','$hashpass')";
        $res = mysqli_query($con, $query);
        if ($res) {
            header("Location: allusers.php?msg=User Added Successfully&type=success");
        } else {
            header("Location: adduser.php?msg=Something went wrong&type=danger");

        }
    }
}

?>
<?php include("includes/header.php") ?>
<div class="container">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h1 class="m-0 font-weight-bold text-primary">Add New User</h1>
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
                        required>
                    <label for="registerName">Full Name</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="registerEmail" name="email" placeholder="Email"
                        required>
                    <label for="registerEmail">Email address</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="registerPassword" name="password"
                        placeholder="Password" required>
                    <label for="registerPassword">Password</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="registerPassword" name="cpassword"
                        placeholder="Password" required>
                    <label for="registerPassword">Confirm Password</label>
                </div>

                <input type="submit" name="registerbtn" class="btn btn-primary" value="Add User">

            </form>
        </div>
    </div>

</div>
<?php include("includes/footer.php") ?>