<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Appointment | DKT Empowerment Solutions</title>
    <link rel="stylesheet" href="../css/createappointment.css">
</head>
<body class="login-page">
    <main class="login-container">
        <section class="login-card">
            <h1>DKT Empowerment Solutions</h1>
            <h2>Schedule an Appointment!</h2>

            <form action="createappointment.php" method="post">
                <div class="form-group">
                    <label for="type_of">Personal Coaching Session</label>
                    <input type="radio" id="type_of" name="type_of" value="Personal Coaching Session" required>
                    <label for="type_of">Goal-Setting Session</label>
                    <input type="radio" id="type_of" name="type_of" value="Goal-Setting Session" required>
                    <label for="type_of">Follow-Up Coaching Session</label>
                    <input type="radio" id="type_of" name="type_of" value="Follow-Up Coaching Session" required>
                </div>
            
                <div class="form-group">
                    <label for="date">Date of Appointment</label>
                    <input type="date" id="date" name="date" placeholder="Enter the date of your appointment" required>
                </div>

                <div class="form-group">
                    <label for="start_time">Start Time of Appointment</label>
                    <input type="time" id="start_time" name="start_time" placeholder="Enter the start time of your appointment" required>
                </div>

                <div class="form-group">
                    <label for="duration">Duration of Appointment</label>
                    <input type="number" step="0.1" id="duration" name="duration" placeholder="Enter the duration in hours" required>
                </div>

                <button type="submit" class="login-button" value="createAppointment">Create Appointment</button>
            </form>

            <a class="home-button" href="userdashboard.html">Back to Dashboard</a>
            <a class="home-button" href="projecthome.html">Back to Home</a>
        </section>
    </main>
</body>

<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    session_start();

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

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // SQL query 1 - client ID access --> session test!
        $sql = $conn->prepare("SELECT client_id FROM client_accounts WHERE email = ?");
        $sql->bind_param("s", $_SESSION['email']);
        $sql->execute();
        $result = $sql->get_result();
        $client = $result->fetch_assoc();
        $_SESSION['client_id'] = $client['client_id'];
        
        $type_of = $_POST['type_of'];
        $date = $_POST['date'];
        $start_time = $_POST['start_time'];
        $duration = $_POST['duration']*60;
        $start = new DateTimeImmutable($start_time);
        $end = $start->modify("+{$duration} minutes");
        $end_time = $end->format('H:i:s'); 

        // $result = create_appointment($_SESSION['client_id'], $type_of, $date, $start_time, $duration);
        $sql = $conn->prepare('INSERT INTO appointments (client_id, appointment_type, appointment_date, appointment_duration, appointment_start, appointment_end) VALUES (?, ?, ?, ?, ?, ?)');
        $sql->bind_param("ississ", $_SESSION['client_id'], $type_of, $date, $duration, $start_time, $end_time);
        $result = $sql->execute();

        if($result===true){
            echo "<script>alert('Appointment created successfully! You are free to return to the dashboard or home page.');</script>";
        } else {
            echo "<script>alert('Cannot create the appointment. Please try again.');</script>";
        }

    }

?>

</html>
