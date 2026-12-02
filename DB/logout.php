<?php
    session_start();

    $_SESSION = array();

    session_destroy();

    header("Location: ../signup.php");
    $_SESSION['referer'] = "Location: account.php";
    exit();
?>