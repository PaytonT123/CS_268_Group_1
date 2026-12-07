<?php
    // session set-up
    session_start();

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    if(!isset($_SESSION["login"])) {
        die('<script>alert("You did not log in!");
            window.location.href = "login.php";
            </script>');
    }

    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $dbname = "DKT_Empowerment_Solutions";

    $conn = new mysqli($servername, $db_username, $db_password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }



    // SQL query 1 - client ID access --> session test!
    $sql = $conn->prepare("SELECT client_id FROM client_accounts WHERE email = ?");
    // "i" stands for integer; use "s" if your session value is a string
    $sql->bind_param("s", $_SESSION['email']);
    $sql->execute();
    $result = $sql->get_result();
    $client = $result->fetch_assoc();
    $_SESSION['client_id'] = $client['client_id'];



    // SQL query 2 - appointment info access
    $sql = $conn->prepare('SELECT appointment_type, appointment_date, appointment_duration, appointment_start FROM appointments WHERE client_id = ?');
    $sql->bind_param("i", $_SESSION['client_id']);
    $sql->execute();
    $result = $sql->get_result();
    $appointment_info = $result->fetch_all(MYSQLI_ASSOC);

    for ($i = 0; $i < count($appointment_info); $i++) {
        $date = DateTime::createFromFormat('Y-m-d', $appointment_info[$i]['appointment_date']); //converts date format from "YYYY-MM-DD" to "Month Day-th, Year"
        $appointment_info[$i]['appointment_date'] = $date->format('F jS, Y');
    }

    for ($i = 0; $i < count($appointment_info); $i++) {
        $appointment_info[$i]['appointment_start'] = date('g:i a', strtotime($appointment_info[$i]['appointment_start'])); //converts time from "00:00:00" to "00:00 am/pm"
    }

?>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Previous Appointments | DKT Empowerment Solutions</title>
    <link rel="stylesheet" href="../css/previousappointments.css">
</head>
<body class="appointments-page">
    <main class="appointments-container">
        <header class="appointments-header">
            <h1>DKT Empowerment Solutions</h1>
            <h2>Previous Appointments</h2>
            <p>Review your completed coaching sessions below.</p>
        </header>

        <section class="appointment-list" aria-label="Appointment history">
            <!-- next step: access info from database to test input into one "card" --DONE!
                Now, try for or while loop to create cards for all previous appointments....-->
            <article class="appointment-card">
                <div class="appointment-details">
                    <h3><?= $appointment_info['appointment_type'] ?></h3> 
                    <p><strong>Date: </strong><?= $appointment_info['appointment_date'] ?></p>
                    <p><strong>Time: </strong><?= $appointment_info['appointment_start'] ?></p>
                    <p><strong>Duration: </strong><?= $appointment_info['appointment_duration'] ?> minutes</p>
                </div>
                <span class="appointment-status">Completed</span>
            </article>

        
        </section>

        <div class="page-links">
            <a class="page-button secondary-button" href="userdashboard.html">Back to Dashboard</a>
            <a class="page-button" href="projecthome.html">Back to Home</a>
        </div>
    </main>
</body>

<?php
    foreach ($appointment_info as $appointment) {
        echo '<article class="appointment-card">';
        echo '<div class="appointment-details">';
        echo '<h3>' . htmlspecialchars($appointment['appointment_type']) . '</h3>';
        echo '<p><strong>Date: </strong>' . htmlspecialchars($appointment['appointment_date']) . '</p>';
        echo '<p><strong>Time: </strong>' . htmlspecialchars($appointment['appointment_start']) . '</p>';
        echo '<p><strong>Duration: </strong>' . htmlspecialchars($appointment['appointment_duration']) . ' minutes</p>';
        echo '</div>';
        echo '<span class="appointment-status">Completed</span>';
        echo '</article>';
    }
?>

<script>

</script>
</html>


<!-- These are sample entries for the page layout. Replace them with real appointment details.
            <article class="appointment-card">
                <div class="appointment-details">
                    <h3>Goal-Setting Session</h3>
                    <p><strong>Date:</strong> September 30, 2026</p>
                    <p><strong>Time:</strong> 1:30 PM</p>
                    <p><strong>Coach:</strong> DKT Empowerment Solutions</p>
                </div>
                <span class="appointment-status">Completed</span>
            </article>

            <article class="appointment-card">
                <div class="appointment-details">
                    <h3>Follow-Up Coaching Session</h3>
                    <p><strong>Date:</strong> September 16, 2026</p>
                    <p><strong>Time:</strong> 11:00 AM</p>
                    <p><strong>Coach:</strong> DKT Empowerment Solutions</p>
                </div>
                <span class="appointment-status">Completed</span>
            </article> -->