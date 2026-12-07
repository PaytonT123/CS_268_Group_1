<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Clear session variables
    $_SESSION = []; 

    // Destroy the session on the server
    session_destroy(); 

    // Redirect back to login page
    header("Location: ../htmlpages/login.php");
    exit;
}
?>