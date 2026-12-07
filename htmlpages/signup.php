<html lang="en">
    <?php include "../backend/signupfunctions.php";?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | DKT Empowerment Solutions</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body class="login-page">
    <main class="login-container">
        <section class="login-card">
            <h1>DKT Empowerment Solutions</h1>
            <h2>Welcome!</h2>
            <p class="login-intro">Sign up to access your account and appointments.</p>

            <form action="signup.php" method="post">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password1" placeholder="Enter your password" autocomplete="current-password" required>
                </div>

                <div class="form-group">
                    <label for="password">Confirm Password</label>
                    <input type="password" id="password" name="password2" placeholder="Confirm your password" autocomplete="current-password" required>
                </div>

                <button type="submit" class="login-button" value="signup">Sign Up</button>
            </form>

            <a class="home-button" href="login.php">Already have an account?<br>Click here to Log-in!</a>
            <a class="home-button" href="projecthome.html">Back to Home</a>
        </section>
    </main>
</body>

<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if(empty($_POST['email']) || empty($_POST['password1']) || empty($_POST['password2'])){
            die("<script>alert('Please enter an email and password!');</script>");
        }
        if($_POST['password1'] != $_POST['password2']){
            die("<script>alert('Passwords do not match!');</script>");
        }

        $email = $_POST['email'];
        $password = $_POST['password1'];

        $email = htmlspecialchars($email);
        $password = htmlspecialchars($password);

        $result = make_user($email, $password);

        if($result===true){
            session_start();
            $_SESSION["login"] = true;
            $_SESSION["email"] = $email;

            header("Location: userdashboard.html");
        } else {
            echo $result;
            echo "<script>alert('Error in creating account!');</script>";
        }
    }
?>

</html>
