<html>
    <?php include "../backend/loginFunctions.php";?>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | DKT Empowerment Solutions</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body class="login-page">
    <main class="login-container">
        <section class="login-card">
            <h1>DKT Empowerment Solutions</h1>
            <h2>Welcome Back!</h2>
            <p class="login-intro">Log in to access your account and appointments.</p>

            <form action="login.php" method="post">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>

                <button type="submit" class="login-button" value="login">Log In</button>
            </form>

            <a class="home-button" href="signup.php">Click here to Sign-Up!</a>
            <a class="home-button" href="ProjectHome.html">Back to Home</a>
        </section>
    </main>
</body>

<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Only run when the form was actually submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if(empty($_POST['email']) || empty($_POST['password'])){
            die("<script>alert('Please enter your email and password!');</script>");
        }
        $email = $_POST['email'];
        $password = $_POST['password'];

        $email = htmlspecialchars($email);
        $password = htmlspecialchars($password);

        $result = check_user($email, $password);

        if($result===true){
            session_start();
            $_SESSION["login"] = true;
            $_SESSION["email"] = $email;

            header("Location: userDashboard.html");
        } else {
            echo $result;
            echo "<script>alert('Cannot match the email and the password you provided!');</script>";
        }
    }
?>

</html>
