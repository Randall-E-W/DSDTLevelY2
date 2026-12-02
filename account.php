<?php
    session_start();

    require('DB/toka_connection.php');

    // console_log($_POST);

    // console_log($_SESSION['user']['userid']);

    // console_log($_SESSION['referer']);

    if (!isset($_SESSION['user']['userid'])) {
        console_log("Redirected");
        $_SESSION['referer'] = "Location: account.php";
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
    <title>ToKa Fitness: My Account</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/account.css">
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
        <section class="account-intro shell">
            <h1>My account</h1>
            <div class="intro-message">
                <p>Welcome back. Your next session, your plans,<br>and your community — all in one place.</p>
                <a class="logout-button" href="DB/logout.php">Log out ↗</a>
            </div>
        </section>

        <section class="bookings-section shell" aria-labelledby="bookings-heading">
            <div class="bookings-layout">
                <div class="upcoming-bookings">
                    <h2 class="section-title" id="bookings-heading">Your bookings</h2>
                    <p class="section-description">Make time for your next move. Manage upcoming sessions or revisit your training history.</p>
                    <p class="list-eyebrow">Upcoming · 3</p>
                    <div class="booking-list">
                        <article class="booking-card">
                            <div class="booking-date"><span>Thu</span><strong>12</strong><span>Nov</span></div>
                            <div class="booking-info">
                                <h3>Outdoor running</h3>
                                <p>10:00–13:00 <span>·</span> Trainer: Maya R.</p>
                            </div>
                            <div class="booking-actions">
                                <button type="button" class="small-button small-button--dark">Reschedule</button>
                                <button type="button" class="small-button">Cancel</button>
                            </div>
                        </article>
                        <article class="booking-card">
                            <div class="booking-date"><span>Fri</span><strong>13</strong><span>Nov</span></div>
                            <div class="booking-info">
                                <h3>Post-workout stretch routine</h3>
                                <p>13:00–14:00 <span>·</span> Trainer: Not selected</p>
                            </div>
                            <div class="booking-actions">
                                <button type="button" class="small-button small-button--dark">Reschedule</button>
                                <button type="button" class="small-button">Cancel</button>
                            </div>
                        </article>
                        <article class="booking-card">
                            <div class="booking-date"><span>Sat</span><strong>14</strong><span>Nov</span></div>
                            <div class="booking-info">
                                <h3>Low-impact cycling</h3>
                                <p>09:00–12:00 <span>·</span> No trainer</p>
                            </div>
                            <div class="booking-actions">
                                <button type="button" class="small-button small-button--dark">Reschedule</button>
                                <button type="button" class="small-button">Cancel</button>
                            </div>
                        </article>
                    </div>
                </div>
                <aside class="past-bookings">
                    <h2>Past bookings</h2>
                    <article class="past-booking">
                        <h3>Low-impact cycling</h3>
                        <p>10 Nov 2026 · 09:00–11:00</p>
                        <span>Completed</span>
                    </article>
                    <article class="past-booking">
                        <h3>Strength workout</h3>
                        <p>09 Nov 2026 · 07:00–08:00</p>
                        <span>Completed</span>
                    </article>
                    <a class="past-link" href="#">View all past bookings ↗</a>
                </aside>
            </div>
        </section>

        <section class="plans-section">
            <div class="shell">
                <div class="plans-heading">
                    <div>
                        <h2>Your plans, in one place.</h2>
                        <p>Make movement and good food part of your week.</p>
                    </div>
                </div>
                <div class="plan-links">
                    <article class="plan-link plan-link--workout">
                        <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&amp;fit=crop&amp;w=500&amp;q=80" alt="Athlete doing a strength workout" loading="lazy">
                        <div class="plan-link-content">
                            <h3>Workout plan</h3>
                            <p>See your weekly timetable and make room for your next training session.</p>
                            <a href="#">Open workout plan <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>
                    <article class="plan-link plan-link--eating">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&amp;fit=crop&amp;w=500&amp;q=80" alt="A balanced bowl of fresh food" loading="lazy">
                        <div class="plan-link-content">
                            <h3>Eating plan</h3>
                            <p>Keep meal ideas and workout-friendly food inspiration close at hand.</p>
                            <a href="#">Open eating plan <span aria-hidden="true">↗</span></a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="feed-section shell" aria-labelledby="feed-heading">
            <div class="feed-heading">
                <h2 class="section-title" id="feed-heading">Your ToKa feed</h2>
                <p class="section-description">Fresh inspiration, community updates, and a little motivation for your next move.</p>
                <div class="feed-filters" role="group" aria-label="Feed categories">
                    <button class="feed-filter is-selected" type="button" aria-pressed="true">All updates</button>
                    <button class="feed-filter" type="button" aria-pressed="false">Posts</button>
                    <button class="feed-filter" type="button" aria-pressed="false">Newsletters</button>
                </div>
            </div>

            <div class="feed-grid">
                <article class="feed-card">
                    <header class="feed-card-header">
                        <h3>ToKa Fitness</h3>
                        <p>Post · 11 November 2026</p>
                    </header>
                    <img class="feed-image" src="https://images.unsplash.com/photo-1538805060514-97d9cc17730c?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Runner out for a workout" loading="lazy">
                    <div class="feed-card-body">
                        <h4>A little movement, a stronger you.</h4>
                        <p>You don't have to go far to move forward. Step outside, find your pace, and tell us what's keeping you moving this week?</p>
                        <div class="social-actions">
                            <button type="button">♥ Liked · 24</button>
                            <button type="button">Comments · 3</button>
                        </div>
                        <div class="recent-comment">
                            <span>You · Just now</span>
                            <p>This is the motivation I needed today!</p>
                        </div>
                        <form class="comment-form">
                            <label class="visually-hidden" for="comment-post">Write a comment on the movement post</label>
                            <input id="comment-post" type="text" placeholder="Write a comment...">
                            <button type="button">Post comment</button>
                        </form>
                    </div>
                </article>

                <article class="feed-card">
                    <header class="feed-card-header">
                        <h3>ToKa Fitness</h3>
                        <p>Newsletter · 10 November 2026</p>
                    </header>
                    <div class="newsletter-cover">
                        <h3>The ToKa edit</h3>
                        <h4>Small habits. Stronger weeks.</h4>
                        <p>November 2026 / Issue 11</p>
                    </div>
                    <div class="feed-card-body">
                        <h4>The ToKa Edit: November</h4>
                        <p>Small habits, stronger weeks. Explore this month's ideas for movement, good food, and making time for yourself.</p>
                        <a class="newsletter-link" href="#">Read newsletter ↗</a>
                        <div class="social-actions">
                            <button type="button">♡ React · 18</button>
                            <button type="button">Comments · 2</button>
                        </div>
                        <div class="recent-comment">
                            <p>What's one small habit you're working on?</p>
                        </div>
                        <form class="comment-form">
                            <label class="visually-hidden" for="comment-newsletter">Write a comment on the newsletter</label>
                            <input id="comment-newsletter" type="text" placeholder="Write a comment...">
                            <button type="button">Post comment</button>
                        </form>
                    </div>
                </article>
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
    <script src="js/account.js"></script>
</body>
</html>