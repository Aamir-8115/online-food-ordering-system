<?php
include("../connection/connect.php");
//error_reporting(0);

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Check if the user is already logged in using cookies
if (isset($_COOKIE["loggedin"]) && $_COOKIE["loggedin"] === "true" && isset($_COOKIE["username"])) {
    $_SESSION["adm_id"] = $_COOKIE["username"]; // Restore session variable
    header("Location: dashboard.php"); // Redirect to dashboard if user is already logged in
    exit(); // Make sure to exit after redirection
}

// Handle login form submission
if(isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $loginquery = "SELECT * FROM admin WHERE username='$username' && password='".md5($password)."'";
    $result = mysqli_query($db, $loginquery);
    $row = mysqli_fetch_array($result);

    if(is_array($row)) {
        $_SESSION["adm_id"] = $row['adm_id'];

        // Set cookies for remember me functionality
        if(isset($_POST["remember"])) {
            setcookie("loggedin", "true", time()+(10 * 365 * 24 * 60 * 60), "/"); // Cookie set to expire in 10 years
            setcookie("username", $row['adm_id'], time()+(10 * 365 * 24 * 60 * 60), "/"); // Cookie set to expire in 10 years
        }

        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
    <link rel='stylesheet prefetch' href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900'>
    <link rel='stylesheet prefetch' href='https://fonts.googleapis.com/css?family=Montserrat:400,700'>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="css/login.css">
</head>

<body>
    <div class="container">
        <div class="info">
            <h1>Admin Panel</h1>
        </div>
    </div>
    <div class="form">
        <div class="thumbnail"><img src="images/manager.png" /></div>
        <span style="color:red;"><?php echo $message; ?></span>
        <form class="login-form" action="index.php" method="post">
            <input type="text" placeholder="Username" name="username" />
            <input type="password" placeholder="Password" name="password" />
            <input type="checkbox" name="remember" id="remember"><label for="remember">Remember me</label>
            <input type="submit" name="submit" value="Login" />
        </form>
    </div>

    <script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
    <script src='js/index.js'></script>
</body>

</html>
