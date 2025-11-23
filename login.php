<?php
session_start();
include("db.php");
if (isset($_POST["loginbtn"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $userData = mysqli_query($con, "SELECT * FROM users where email = '$email'");
    if (mysqli_num_rows($userData) > 0) {
        $userData = mysqli_fetch_assoc($userData);
        if (password_verify($password, $userData["password"])) {
            $_SESSION["username"] = $userData["name"];
            $_SESSION["email"] = $userData["email"];
            $_SESSION["roleid"] = $userData["role_id"];
            if ($_SESSION["roleid"] == 1) {
                header("Location: admin/index.php");
            } else if ($_SESSION["roleid"] == 2) {
                header("Location: index.php");

            } else {
                header("Location: login.php?msg=Something went wrong!&type=danger");

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Global */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f2f5 0%, #ffffff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        /* Wrapper */
        .form-wrapper {
            width: 700px;
            padding: 2rem;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        /* Form */
        .ecom-form {
            width: 100%;
        }

        .form-title {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
            text-align: center;
            color: #111;
        }

        .form-subtitle {
            font-weight: 400;
            font-size: 0.95rem;
            margin-bottom: 1.8rem;
            text-align: center;
            color: #555;
        }

        /* Buttons */
        .btn-gradient {
            background: linear-gradient(90deg, #ff7e5f 0%, #feb47b 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.65rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        /* Floating Labels */
        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: #ff7e5f;
            font-weight: 600;
        }

        .form-floating>.form-control {
            border-radius: 10px;
            box-shadow: inset 0 1px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid #ddd;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-floating>.form-control:focus {
            border-color: #ff7e5f;
            box-shadow: 0 0 0 0.2rem rgba(255, 126, 95, 0.25);
        }

        /* Links */
        a {
            color: #ff7e5f;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #feb47b;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .form-wrapper {
                padding: 1.5rem;
                border-radius: 12px;
            }
        }
    </style>
</head>

<body>
    <div class="form-wrapper">
        <form id="loginForm" method="POST" class="ecom-form">
            <h2 class="form-title">Welcome Back</h2>
            <p class="form-subtitle">Login to your account</p>
            <?php if (isset($_GET["msg"]) && isset($_GET["type"])) { ?>
                <div class="alert alert-<?php echo $_GET["type"] ?> alert-dismissible fade show" role="alert">
                    <?php echo $_GET["msg"] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

            <?php } ?>
            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="loginEmail" name="email" placeholder="Email" required>
                <label for="loginEmail">Email address</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Password"
                    required>
                <label for="loginPassword">Password</label>
            </div>

            <input type="submit" name="loginbtn" class="btn btn-gradient w-100 mb-3" value="Login">

            <div class="text-center">
                <span>Don't have an account? </span><a href="register.php">Register</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>