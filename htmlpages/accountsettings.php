<?php
    session_start();

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if(!isset($_SESSION["login"])) {
        die("<script>alert('You did not log in!');</script>");
    }

    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $dbname = "DKT_Empowerment_Solutions";

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = new mysqli($servername, $db_username, $db_password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = $conn->prepare("SELECT client_id FROM client_accounts WHERE email = ?");
    $sql->bind_param("s", $_SESSION['email']);
    $sql->execute();
    $client = $sql->get_result()->fetch_assoc();
    $_SESSION['client_id'] = $client['client_id'];

    $message = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if ($_POST['form_type'] === 'info') {
            $email        = trim($_POST['email']);
            $first_name   = trim($_POST['first_name']);
            $last_name    = trim($_POST['last_name']);
            $phone_number = trim($_POST['phone_number']);
            $birth_date   = $_POST['birth_date'] === '' ? null : $_POST['birth_date'];

            if ($email === '' || $first_name === '' || $last_name === '') {
                $message = "Email, first name, and last name are required.";
            } else {
                $sql = $conn->prepare("UPDATE client_accounts SET email = ? WHERE client_id = ?");
                $sql->bind_param("si", $email, $_SESSION['client_id']);

                if (!$sql->execute()) {
                    $message = $conn->errno === 1062
                        ? "That email is already used by another account."
                        : "Could not update your email. Please try again.";
                } else {
                    $_SESSION['email'] = $email;

                    $sql = $conn->prepare(
                        "INSERT INTO client_info (client_id, first_name, last_name, phone_number, birth_date)
                         VALUES (?, ?, ?, ?, ?)
                         ON DUPLICATE KEY UPDATE first_name = VALUES(first_name), last_name = VALUES(last_name),
                                                 phone_number = VALUES(phone_number), birth_date = VALUES(birth_date)"
                    );
                    $sql->bind_param("issss", $_SESSION['client_id'], $first_name, $last_name, $phone_number, $birth_date);

                    $message = $sql->execute()
                        ? "Your information was updated!"
                        : "Could not update your information. Please try again.";
                }
            }
        }

        if ($_POST['form_type'] === 'password') {
            $current  = $_POST['current_password'];
            $new1     = $_POST['new_password1'];
            $new2     = $_POST['new_password2'];

            $sql = $conn->prepare("SELECT password FROM client_accounts WHERE client_id = ?");
            $sql->bind_param("i", $_SESSION['client_id']);
            $sql->execute();
            $hash = $sql->get_result()->fetch_assoc()['password'];

            if (!password_verify($current, $hash)) {
                $message = "Your current password is wrong.";
            } elseif ($new1 !== $new2) {
                $message = "New passwords do not match.";
            } elseif ($new1 === '') {
                $message = "Please enter a new password.";
            } else {
                $new_hash = password_hash($new1, PASSWORD_DEFAULT);
                $sql = $conn->prepare("UPDATE client_accounts SET password = ? WHERE client_id = ?");
                $sql->bind_param("si", $new_hash, $_SESSION['client_id']);

                $message = $sql->execute()
                    ? "Your password was changed!"
                    : "Could not change your password. Please try again.";
            }
        }
    }

    $sql = $conn->prepare(
        "SELECT a.email, i.first_name, i.last_name, i.phone_number, i.birth_date
         FROM client_accounts a
         LEFT JOIN client_info i ON a.client_id = i.client_id
         WHERE a.client_id = ?"
    );
    $sql->bind_param("i", $_SESSION['client_id']);
    $sql->execute();
    $info = $sql->get_result()->fetch_assoc();

    $conn->close();

    function show($value) {
        return htmlspecialchars($value ?? '');
    }
?>

<html>
<head>
    <title>Account Settings | DKT Empowerment Solutions</title>
    <link rel="stylesheet" href="../css/createAppointment.css">
</head>
<body class="login-page">
    <main class="login-container">
        <section class="login-card">
            <h1>DKT Empowerment Solutions</h1>
            <h2>Account Settings</h2>

            <?php if ($message !== ""): ?>
                <p class="login-intro"><strong><?= show($message) ?></strong></p>
            <?php endif; ?>

            <form action="accountSettings.php" method="post">
                <input type="hidden" name="form_type" value="info">

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= show($info['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="<?= show($info['first_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="<?= show($info['last_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input type="tel" id="phone_number" name="phone_number" value="<?= show($info['phone_number']) ?>" placeholder="715-555-1234">
                </div>

                <div class="form-group">
                    <label for="birth_date">Birth Date</label>
                    <input type="date" id="birth_date" name="birth_date" value="<?= show($info['birth_date']) ?>">
                </div>

                <button type="submit" class="login-button">Save Changes</button>
            </form>

            <h2 style="margin-top: 30px;">Change Password</h2>

            <form action="accountSettings.php" method="post">
                <input type="hidden" name="form_type" value="password">

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                </div>

                <div class="form-group">
                    <label for="new_password1">New Password</label>
                    <input type="password" id="new_password1" name="new_password1" autocomplete="new-password" required>
                </div>

                <div class="form-group">
                    <label for="new_password2">Confirm New Password</label>
                    <input type="password" id="new_password2" name="new_password2" autocomplete="new-password" required>
                </div>

                <button type="submit" class="login-button">Change Password</button>
            </form>

            <a class="home-button" href="userDashboard.html">Back to Dashboard</a>
            <a class="home-button" href="ProjectHome.html">Back to Home</a>
        </section>
    </main>
</body>
</html>