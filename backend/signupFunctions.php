<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    function make_user($email_input, $password_input) {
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

        if($result->num_rows>0) {
            $conn->close();
            echo "<script>alert('This email already has an account!');</script>";
            return false;
        } else {
            $password_hashed = password_hash($password_input, PASSWORD_DEFAULT);
            $sql = "INSERT INTO client_accounts (email, password) VALUES ('$email_input', '$password_hashed')";
            $result = $conn->query($sql);

            if ($result) {
                echo "<script>alert('Account Created Successfully!');</script>";
                return true;
            } 
            else {
                echo "<script>alert('Error in creating account: ' . $sql . '<br>' . mysqli_error($conn).'<br>');</script>";
                return false;
            }
        }


    }

?>