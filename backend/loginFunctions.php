<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    function check_user($email_input, $password_input) {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "DKT_Empowerment_Solutions";
        //disable mysqli error report
        mysqli_report(MYSQLI_REPORT_OFF);
        // Create connection
        //i here means improved
        $conn = new mysqli($servername, $username, $password, $dbname);
        // Check connection
        if ($conn->connect_error){
                //Print a message and terminate the current script:
                die("Connection failed: ".$conn->connect_error);
            }


        $sql = "SELECT * FROM client_accounts WHERE email = '$email_input';";

        $result = $conn->query($sql);

        if(!$result) {
            $conn->close();
            return "sql operation error!";
        }

        if($result->num_rows>0){
            $conn->close();
            $hash_password = $result->fetch_assoc()["password"];

            if(password_verify($password_input, $hash_password)) {
                return true;
            } else {
                echo "<script>alert('The password you entered is wrong!');</script>";
                return false;
            }
        } else {
            echo "<script>alert('The email you entered is wrong!');</script>";
            return false;
            $conn->close();
        }

    }

?>