<?php
    session_start();

    require('DB/toka_connection.php');

    // console_log($_POST);

    // console_log($_SESSION['user']['userid']);

    // console_log($_SESSION['referer']);

    if (!isset($_SESSION['user']['userid'])) {
        console_log("Redirected");
        $_SESSION['referer'] = "Location: plans.php";
        header("Location: signup.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f3ed">
    <title>ToKa Fitness: Workout and Eating Plans</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/plans.css">
</head>
<body>
    <header class="site-header shell">
        <a class="brand" href="#" aria-label="ToKa Fitness home">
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
        <section class="plans-intro shell" id="plans">
            <h1>Workout and<br>eating plans</h1>
            <p>Make room for movement and good food.<br>Build your week, choose your trainer,<br>and keep your favourite articles close.</p>
        </section>

        <section class="planner shell" aria-label="Weekly workout and meal planner">
            <div class="planner-toolbar">
                <h2>Your week, your pace.</h2>
                <div class="planner-actions">
                    <span class="save-status"><span aria-hidden="true"></span>Unsaved changes</span>
                    <button class="toolbar-button toolbar-button--dark" type="button">＋ Add activity</button>
                    <button class="toolbar-button toolbar-button--orange" type="button">Save plan</button>
                </div>
            </div>
            <div class="timetable-scroll" tabindex="0" aria-label="Scroll to view the full weekly timetable">
                <div class="week-grid" id="week-grid" aria-label="Weekly timetable"></div>
            </div>
            <p class="planner-hint">Choose an empty time slot to add an activity.</p>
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
                    <a href="index.html">Home</a><a href="guide.php">Guide to Healthy Living</a><a href="account.php">My Account</a>
                </div>
                <div class="footer-column">
                    <h2>ToKa Fitness</h2>
                    <a href="about.html">About us</a><a href="plans.php">Workout and Eating Plans</a><a href="membership.php">Start your fitness journey</a>
                </div>
                <div class="footer-column">
                    <h2>Follow along</h2>
                    <a href="#">Instagram ↗</a><a href="#">YouTube ↗</a><a href="#">Facebook ↗</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© 2026 ToKa Fitness. All rights reserved.</span>
                <div class="legal-links"><a href="#">Privacy policy</a><a href="#">Terms of use</a></div>
            </div>
        </div>
    </footer>
    <script src="js/plans.js"></script>
</body>
</html>