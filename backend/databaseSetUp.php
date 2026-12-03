<html>
<head>

<title>Database Set Up</title>
</head>
<body>

<?php
//connect to mysql

$servername = "localhost";
$username = "root";
$password = "";
//disable mysqli error report
mysqli_report(MYSQLI_REPORT_OFF);
// Create connection
//i here means improved
$conn = new mysqli($servername, $username, $password);
// Check connection
if ($conn->connect_error){
    //Print a message and terminate the current script:
    die("Connection failed: ".$conn->connect_error);
}



// create company database
$sql = "CREATE DATABASE DKT_Empowerment_Solutions;";

if ($conn->query($sql) === TRUE) {
    echo "Database created successfully"."<br>";
} 
else {
    echo "Error creating database: " . $conn->error."<br>";
}



// switch to company database
$sql = "USE DKT_Empowerment_Solutions;";

if ($conn->query($sql) === TRUE) {
    echo "Database changed successfully"."<br>";
} 
else {
    echo "Error changing database: " . $conn->error."<br>";
}



// create table to hold client accounts login information
$sql = "CREATE TABLE client_accounts (client_id INT NOT NULL PRIMARY KEY AUTO_INCREMENT, email VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL);";

if ($conn->query($sql) === TRUE) {
    echo "Client Accounts Table created successfully"."<br>";
} 
else {
    echo "Error creating table: " . $conn->error."<br>";
}
// test data: create example user account for testing, insert it into the client_accounts table, and 
//      access (and print) the user_id of the example user account
$email = "nancydrew175@example.com";
$password = "Flagship1930";
$password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO client_accounts(email, password) VALUES ('$email', '$password')";
$result = $conn->query($sql);

if ($result) {
    echo "New record created successfully"."<br>";
} 
else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn)."<br>";
}

$sql = "SELECT client_id FROM client_accounts WHERE email = '$email';";
$user_id_result = $conn->query($sql);
if(!$user_id_result) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn)."<br>";
} else {
    $user_id = $user_id_result->fetch_assoc()["client_id"];
    echo "User ID for $email is: $user_id"."<br>";
}



// create table to hold client information
$sql = "CREATE TABLE client_info (client_id INT NOT NULL PRIMARY KEY, first_name VARCHAR(50) NOT NULL, last_name VARCHAR(50) NOT NULL, phone_number VARCHAR(20), birth_date DATE, FOREIGN KEY (client_id) REFERENCES client_accounts(client_id));";

if ($conn->query($sql) === TRUE) {
    echo "Client Info Table created successfully"."<br>";
} 
else {
    echo "Error creating table: " . $conn->error."<br>";
}
// test data: create example data for the example user account and insert it into the client_info table
$first_name = "Nancy";
$last_name = "Drew";
$phone_number = "715-555-1234";
$birth_date = "1990-11-28";

$sql = "INSERT INTO client_info(client_id, first_name, last_name, phone_number, birth_date) VALUES ('$user_id', '$first_name', '$last_name', '$phone_number', '$birth_date')";
$result = $conn->query($sql);

if ($result) {
    echo "New record created successfully"."<br>";
} 
else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn)."<br>";
}



// create table to hold appointments information
$sql = "CREATE TABLE appointments (appointment_id INT NOT NULL PRIMARY KEY AUTO_INCREMENT, client_id INT NOT NULL, appointment_type varchar(50) NOT NULL, appointment_date DATE NOT NULL, appointment_duration INT NOT NULL, appointment_start TIME NOT NULL, appointment_end TIME, FOREIGN KEY (client_id) REFERENCES client_accounts(client_id));";

if ($conn->query($sql) === TRUE) {
    echo "Appointments Table created successfully"."<br>";
} 
else {
    echo "Error creating table: " . $conn->error."<br>";
}
// test data: create example appointment data and insert it into the appointments table
$appointment_type = 'Goal-Setting Session';
$appointment_date = '2027-02-01';
$appointment_duration = 60;
$appointment_start = '10:00:00';
// $appointment_duration_seconds = SEC_TO_TIME($appointment_duration*60);
// ADDTIME($appointment_start, $appointment_duration_seconds))";

$sql = "INSERT INTO appointments(client_id, appointment_type, appointment_date, appointment_duration, appointment_start, appointment_end) VALUES ('$user_id', '$appointment_type', '$appointment_date', '$appointment_duration', '$appointment_start', ADDTIME('$appointment_start', SEC_TO_TIME($appointment_duration*60)))";
$result = $conn->query($sql);

if ($result) {
    echo "New record created successfully"."<br>";
} 
else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn)."<br>";
}

#----------------------------------------------------------------------------------------------------------

echo "Create Database and Table successfully"."<br>";
$conn->close(); 
?> 

<a href="../htmlpages/login.php">Link back to login page</a>

</body>
</html>
