<?php
    session_start();
    
    require('DB/toka_connection.php');

    // echo(var_dump($_SESSION['membercreation']));

    // console_log($_SESSION['membercreation']);

    // echo(var_dump($_POST));

    // console_log($_POST);

    // console_log($_SESSION['user']['userid']);
    
    // console_log($_SESSION['referer']);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        switch ($_POST['submit']) {
            case 'register':
                $email = test_input($_POST['email']);
                $password = test_input($_POST['password']);
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $emailcheck = $conn->prepare("SELECT email FROM user WHERE email = ?");
                $emailcheck->execute([$email]);
                $matches = $emailcheck->fetchAll();
                
                if ($matches) {
                    $status = "Email is already in use";
                } else {
                    // if ($_SESSION['membercreation']) {
                    //     $sql = $conn->prepare("INSERT INTO user (email, password, firstname, lastname, ccnumber, ccexpiry, ccscode, phone, address, planid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        
                    //     $usercreation = array_merge([$email, $hashedPassword], $_SESSION['membercreation']);

                    //     unset($_SESSION['membercreation']);
                        
                    //     try {
                    //         $sql->execute($usercreation);
                    //         console_log("Membership created successfully");
                    //         $status = "Account created successfully";
                    //         $_SESSION['user']['userid'] = $conn->lastInsertId();
                    //         // header("Location: account.php");
                    //         // exit();
                        
                    //     } catch (PDOException $ex) {
                    //         $status = "Error: " . $ex->getMessage();
                    //     }
                    // } else {
                        $sql = $conn->prepare("INSERT INTO user (email, password) VALUES (?, ?)");

                        // $emptycreation = ["0", "0", "0", "0", "0", "0", "0"];

                        // $usercreation = array_merge([$email, $hashedPassword], $emptycreation,[0]);

                        try {
                            $sql->execute([$email, $hashedPassword]);
                            $status = "Account created successfully";
                            $_SESSION['user']['userid'] = $conn->lastInsertId();
                            header($_SESSION['referer']);
                            unset($_SESSION['referer']);
                            exit();
                        
                        } catch (PDOException $ex) {
                            $status = "Error: " . $ex->getMessage();
                        }
                    // }
                }
                console_log($status);
                console_log("Registering");
                break;
            
            case 'login':
                $email = test_input($_POST['loginemail']);
                $password = test_input($_POST['loginpassword']);

                $emailcheck = $conn->prepare("SELECT password, id, planid FROM user WHERE email = ?");
                $emailcheck->execute([$email]);
                $matches = $emailcheck->fetchAll();
                
                if ($matches) {
                    if (password_verify($password, $matches[0]['password'])) {
                        // if ($_SESSION['membercreation']) {
                        //     $sql = "UPDATE user SET firstname = ?, lastname = ?, ccnumber = ?, ccexpiry = ?, ccscode = ?, phone = ?, address = ?, planid = ? WHERE id = ?";

                        //     $querystat = $conn->prepare($sql);

                        //     console_log($matches);
                            
                        //     $userupdate = array_merge($_SESSION['membercreation'], [$matches[0]['id']]);
            
                        //     unset($_SESSION['membercreation']);
                            
                        //     try {
                        //         $querystat->execute($userupdate);
                        //         console_log("Membership inserted successfully");
                        //     } catch (PDOException $ex) {
                        //         $status = "Error: " . $ex->getMessage();
                        //     }
                        // }
                        $status = "Sign in successful";
                        $_SESSION['user']['userid'] = $matches[0]['id'];
                        // echo $matches[0]['planid'];
                        $_SESSION['user']['planid'] = $matches[0]['planid'];
                        header($_SESSION['referer']);
                        unset($_SESSION['referer']);
                        exit();
                    } else {
                        $status = "Error: Incorrect password";
                    }
                } else {
                    $status = "Email not found";
                }
                
                console_log("Logging");
                console_log($status);
                break;
            
            default:
                console_log("Submission not detected");
                break;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f3ed">
    <title>ToKa Fitness: Login and Signup</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/signup.css">
</head>
<body>
    <header class="site-header shell">
        <a class="brand" href="index.html" aria-label="ToKa Fitness home">
            <span class="brand-name">ToKa</span><span class="brand-tag">FITNESS</span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="index.html">Home</a>
            <a href="about.html">About Us</a>
            <a href="guide.php">Guide to Healthy Living</a>
            <a href="plans.php">Workout and Eating Plans</a>
        </nav>
        <div class="header-actions">
            <a class="header-button header-button--orange" href="account.php">My account</a>
            <a class="header-button header-button--dark" href="membership.php">Start your fitness journey ↗</a>
        </div>
    </header>

    <main>
        <section class="signup-section shell" aria-labelledby="signup-heading">
            <aside class="promo-card">
                <img src="https://images.pexels.com/photos/3764011/pexels-photo-3764011.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1200" alt="Two runners preparing for an outdoor workout">
                <div class="promo-copy">
                    <h2>Make your<br>next move.</h2>
                    <p>One account. Your bookings, your plans, and your ToKa community — all together.</p>
                    <span class="orange-mark" aria-hidden="true"></span>
                </div>
            </aside>

            <div class="signup-form-panel">
                <p class="eyebrow">Login / Signup</p>
                <h1 id="signup-heading">Create your account</h1>
                <p class="form-intro">New here? Start your next chapter with ToKa Fitness.</p>

                <form id="signup-form" class="account-form" action="signup.php" method="post">
                    <div class="form-field">
                        <label for="signup-email">Email</label>
                        <input id="signup-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
                    </div>
                    <div class="form-field">
                        <label for="signup-password">Password</label>
                        <input id="signup-password" name="password" type="password" autocomplete="new-password" placeholder="Create a password" minlength="8" required>
                    </div>
                    <div class="form-field">
                        <label for="confirm-password">Re-enter password</label>
                        <input id="confirm-password" name="confirmPassword" type="password" autocomplete="new-password" placeholder="Re-enter your password" required>
                    </div>
                    <button class="submit-button submit-button--orange" name="submit" type="submit" value="register">Sign up<span aria-hidden="true">↗</span></button>
                    <p class="form-feedback" id="signup-feedback" aria-live="polite"></p>
                    <p class="terms-note">By signing up, you agree to our <a href="#">Terms of use</a> and <a href="#">Privacy policy</a>.</p>
                </form>
            </div>
        </section>

        <section class="login-section" aria-labelledby="welcome-heading">
            <div class="login-layout shell">
                <div class="welcome-copy">
                    <p class="eyebrow">Already part of ToKa?</p>
                    <h2 id="welcome-heading">Good to<br>have you<br>back.</h2>
                    <p>Log in to manage your bookings, pick up your plans, and connect with the ToKa community.</p>
                </div>

                <div class="login-card" id="login-panel">
                    <p class="eyebrow">Welcome back</p>
                    <h2>Log in to your account</h2>
                    <form id="login-form" class="account-form" action="signup.php#login-panel" method="post">
                        <div class="form-field">
                            <label for="login-email">Email</label>
                            <input id="login-email" name="loginemail" type="email" autocomplete="email" placeholder="you@example.com" required>
                        </div>
                        <div class="form-field">
                            <label for="login-password">Password</label>
                            <input id="login-password" name="loginpassword" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                        </div>
                        <a class="forgot-password" href="#">Forgot password?</a>
                        <button class="submit-button submit-button--dark" name="submit" type="submit" value="login">Log in<span aria-hidden="true">↗</span></button>
                        <p class="form-feedback" id="login-feedback" aria-live="polite"></p>
                        <p class="login-note">Your next session is waiting. Let's pick up where you left off.</p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="shell">
            <div class="footer-main">
                <div class="footer-brand">
                    <a class="brand" href="index.html"><span class="brand-name">ToKa</span><span class="brand-tag">FITNESS</span></a>
                    <p>A little movement. A stronger you.</p>
                </div>
                <div class="footer-column">
                    <h2>Explore</h2>
                    <a href="index.html">Home</a>
                    <a href="guide.php">Guide to Healthy Living</a>
                    <a href="account.php">My Account</a>
                </div>
                <div class="footer-column">
                    <h2>ToKa Fitness</h2>
                    <a href="about.html">About us</a>
                    <a href="plans.php">Workout and Eating Plans</a>
                    <a href="membership.php">Start your fitness journey</a>
                </div>
                <div class="footer-column">
                    <h2>Follow along</h2>
                    <a href="#">Instagram ↗</a>
                    <a href="#">YouTube ↗</a>
                    <a href="#">Facebook ↗</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© 2026 ToKa Fitness. All rights reserved.</span>
                <div class="legal-links"><a href="#">Privacy policy</a><a href="#">Terms of use</a></div>
            </div>
        </div>
    </footer>
    <script src="js/signup.js"></script>
</body>
</html>