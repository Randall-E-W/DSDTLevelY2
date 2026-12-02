<!-- <?php
    session_start();

    require('toka_connection.php');
    
    // $name = $email = $gender = $comment = $website = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $membership = test_input($_POST["membership"]);

        $fname = test_input($_POST["firstname"]);
        $lname = test_input($_POST["lastname"]);

        $ccnumber = test_input($_POST["cardnumber"]);
        $ccexpiry = test_input($_POST["expiry"]);
        $ccscode = test_input($_POST["securitycode"]);

        foreach (array($_POST["street"],
                        $_POST["apartment"],
                        $_POST["city"],
                        $_POST["region"],
                        $_POST["postalcode"],
                        $_POST["country"]
                        ) as $addresspiece) {
            $addressarray[] = test_input($addresspiece);
        }

        $address = implode(", ", $addressarray);
        // $address = test_input($_POST["address"]);

        // $email = test_input($_POST["email"]);
        $phone = test_input($_POST["phone"]);

        $membercreation = [$fname, $lname, $ccnumber, $ccexpiry, $ccscode, $phone, $address, $membership];
        
        // echo(var_dump($membercreation));
        
        console_log("Validated");

        if (!isset($_SESSION['userid'])) {
            // $sql = "INSERT INTO user (firstname, lastname, ccnumber, ccexpiry, ccscode, phone, address, planid) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            // $querystat = $conn->prepare($sql);

            // $querystat->execute($membercreation);

            // $tempid = $conn->lastInsertId();
            
            // echo(var_dump($tempid));
            
            console_log("Redirected");

            // $emailcheck = $conn->prepare("SELECT email FROM user WHERE email = ?");
            // $emailcheck->bind_param(1, $email, PDO::PARAM_INT);
            // $emailcheck->execute();
            
            $_SESSION['membercreation'] = $membercreation;
            
            header("Location: ../signup.php");
            exit();
        } else {
            $sql = "UPDATE user SET firstname = ?, lastname = ?, ccnumber = ?, ccexpiry = ?, ccscode = ?, phone = ?, address = ?, planid = ? WHERE id = ?";

            $querystat = $conn->prepare($sql);
            
            $memberupdate = [$fname, $lname, $ccnumber, $ccexpiry, $ccscode, $phone, $address, $membership, $_SESSION['userid']];
            
            $querystat->execute($memberupdate);

            console_log("Updated");
        }

        console_log("Received");
        
    }

    console_log("Working");
?> -->