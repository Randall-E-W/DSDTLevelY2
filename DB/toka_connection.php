<?php
    function console_log($output, $with_script_tags = true) {
        $js_code = 'console.log(' . json_encode($output, JSON_HEX_TAG) .
        ');';
        if ($with_script_tags) {
        $js_code = '<script>' . $js_code . '</script>';
        }
        echo $js_code;
    }

    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        console_log("Testing: " . $data);
        return $data;
    }

    require('toka_config.php');
    
    try {
        $conn = new PDO("mysql:host=$SQL_HOST;dbname=$SQL_DB", $SQL_USER, $SQL_PASS);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $status = "Successfully connected";
    }
    
    catch(PDOException $ex) {
        $status = "Connection failure: " .$ex->getMessage();
    }

    console_log($status);
?>