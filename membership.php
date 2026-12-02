<?php
    session_start();

    require('DB/toka_plan_load.php');

    // console_log($_POST);

    // console_log($_SESSION['user']['userid']);

    // console_log($_SESSION['referer']);

    if (!isset($_SESSION['user']['userid'])) {
        // $sql = "INSERT INTO user (firstname, lastname, ccnumber, ccexpiry, ccscode, phone, address, planid) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        // $querystat = $conn->prepare($sql);

        // $querystat->execute($membercreation);

        // $tempid = $conn->lastInsertId();
        
        // echo(var_dump($tempid));
        
        console_log("Redirected");

        // $emailcheck = $conn->prepare("SELECT email FROM user WHERE email = ?");
        // $emailcheck->bind_param(1, $email, PDO::PARAM_INT);
        // $emailcheck->execute();
        
        // $_SESSION['membercreation'] = $membercreation;
        
        $_SESSION['referer'] = "Location: membership.php";
        header("Location: signup.php");
        exit();
    }
    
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

        $sql = "UPDATE user SET firstname = ?, lastname = ?, ccnumber = ?, ccexpiry = ?, ccscode = ?, phone = ?, address = ?, planid = ? WHERE id = ?";

        $querystat = $conn->prepare($sql);
        
        $memberupdate = [$fname, $lname, $ccnumber, $ccexpiry, $ccscode, $phone, $address, $membership, $_SESSION['user']['userid']];
        
        $querystat->execute($memberupdate);

        console_log("Updated");

        $_SESSION['user']['planid'] = $membership;

        console_log("Received");  
    }

    console_log("Working");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f3ed">
    <title>ToKa Fitness: Membership</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/membership.css">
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
        <section class="membership-intro shell">
            <h1>Membership</h1>
            <p>Your next chapter starts here.<br>Choose your membership and take<br>the first step with ToKa Fitness.</p>
        </section>

        <div class="membership-layout shell">
            <section class="signup-panel" aria-label="Membership signup">
                <h2 class="section-title">Choose your membership</h2>
                <p class="form-note">All fields required unless marked optional.</p>

                <form id="membership-form" action="membership.php" method="post">
                    <fieldset class="plan-options" id="plan-grid">
                        <legend class="visually-hidden">Choose a membership plan</legend>
                        <!-- <label class="plan-option is-selected">
                            <input type="radio" name="membership" value="Lorem ipsum" data-description="Lorem ipsum dolor sit amet." checked required>
                            <span class="plan-topline"><span>01 / Lorem ipsum</span><span class="radio-indicator"></span></span>
                            <strong id="ref0">Lorem ipsum</strong>
                            <span class="plan-description">Lorem ipsum dolor sit amet.</span>
                        </label>
                        <label class="plan-option">
                            <input type="radio" name="membership" value="Dolor sit amet" data-description="Consectetur adipiscing elit.">
                            <span class="plan-topline"><span>02 / Lorem ipsum</span><span class="radio-indicator"></span></span>
                            <strong>Dolor sit amet</strong>
                            <span class="plan-description">Consectetur adipiscing elit.</span>
                        </label>
                        <label class="plan-option">
                            <input type="radio" name="membership" value="Consectetur elit" data-description="Ut enim ad minim veniam.">
                            <span class="plan-topline"><span>03 / Lorem ipsum</span><span class="radio-indicator"></span></span>
                            <strong>Consectetur elit</strong>
                            <span class="plan-description">Ut enim ad minim veniam.</span>
                        </label> -->
                    </fieldset>

                    <div class="form-field">
                        <label for="first-name">First name</label>
                        <input id="first-name" name="firstname" type="text" autocomplete="name" placeholder="Your first name" required>
                    </div>

                    <div class="form-field">
                        <label for="last-name">Last name</label>
                        <input id="last-name" name="lastname" type="text" autocomplete="name" placeholder="Your last name" required>
                    </div>

                    <h2 class="form-section-title">Payment details</h2>
                    <div class="form-field full-field">
                        <label for="card-number">Card number</label>
                        <input id="card-number" name="cardnumber" type="text" inputmode="numeric" autocomplete="cc-number" placeholder="1234 1234 1234 1234" pattern="[0-9 ]{13,23}" title="Enter a card number using 13 to 19 digits." required>
                    </div>
                    <div class="field-grid two-fields">
                        <div class="form-field">
                            <label for="expiry">Expiry date</label>
                            <input id="expiry" name="expiry" type="text" inputmode="numeric" autocomplete="cc-exp" placeholder="MM / YY" pattern="(0[1-9]|1[0-2]) ?/ ?[0-9]{2}" title="Enter the expiry date as MM / YY." required>
                        </div>
                        <div class="form-field">
                            <label for="security-code">Security code</label>
                            <input id="security-code" name="securitycode" type="text" inputmode="numeric" autocomplete="cc-csc" placeholder="CVC" pattern="[0-9]{3,4}" title="Enter a 3 or 4 digit security code." required>
                        </div>
                    </div>

                    <h2 class="form-section-title address-title">Personal Details</h2>
                    <div class="field-grid address-fields">
                        <div class="form-field street-field">
                            <label for="street">Street address</label>
                            <input id="street" name="street" type="text" autocomplete="address-line1" placeholder="Street and house number" required>
                        </div>
                        <div class="form-field">
                            <label for="apartment">Apartment / suite <span>(optional)</span></label>
                            <input id="apartment" name="apartment" type="text" autocomplete="address-line2" placeholder="Apartment, suite, etc.">
                        </div>
                        <div class="form-field">
                            <label for="city">City</label>
                            <input id="city" name="city" type="text" autocomplete="address-level2" placeholder="City" required>
                        </div>
                        <div class="form-field">
                            <label for="region">State / region</label>
                            <input id="region" name="region" type="text" autocomplete="address-level1" placeholder="State or region" required>
                        </div>
                        <div class="form-field">
                            <label for="postal-code">Postal code</label>
                            <input id="postal-code" name="postalcode" type="text" autocomplete="postal-code" placeholder="Postal code" required>
                        </div>
                        <div class="form-field country-field">
                            <label for="country">Country</label>
                            <select id="country" name="country" autocomplete="country-name" required>
                                <option value="">Select country</option>
                                <option>Australia</option>
                                <option>Canada</option>
                                <option>Ireland</option>
                                <option>New Zealand</option>
                                <option>United Kingdom</option>
                                <option>United States</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="form-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
                    </div> -->
                    <div class="form-field full-field">
                        <label for="phone">Phone number</label>
                        <input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="Enter phone number" pattern="([0-9]|\+|\(|\)| |\.|-){7,24}" title="Enter a valid phone number." required>
                    </div>

                    <p class="terms-note">By signing up, you agree to our <a href="#">Terms of use</a> and <a href="#">Privacy policy</a>.</p>
                    <button class="submit-button" type="submit">Sign up <span aria-hidden="true">↗</span></button>
                    <p class="submit-message" id="submit-message" aria-live="polite"></p>
                    <p class="existing-member">Already a member? <a href="#">My account ↗</a></p>
                </form>
            </section>

            <aside class="membership-aside">
                <div class="promo-card">
                    <img src="https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Runners enjoying an outdoor workout">
                    <div class="promo-copy">
                        <h2>Your pace.<br>Your plan.</h2>
                        <p>A stronger routine starts with one small step. Find your rhythm, make time to move, and build healthy habits that feel like you.</p>
                        <span class="orange-mark"></span>
                    </div>
                </div>
                <div class="selection-summary" aria-live="polite">
                    <p class="summary-label">Your selection</p>
                    <h2 id="selection-plan-title">Lorem ipsum</h2>
                    <p id="selection-plan-description">Lorem ipsum dolor sit amet.</p>
                    <p id="selection-plan-price">Lorem ipsum dolor sit amet.</p>
                </div>
            </aside>
        </div>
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
    <script>
        let membershipplans = <?php echo json_encode($plans); ?>;
        // console.log(membershipplans);
        // document.getElementById("ref0").innerText = membershipplans[0]['planname'];
        // document.getElementById("plan-grid").innerText = membershipplans;
        const articleGrid = document.getElementById("plan-grid");
        const displayedArticles = [...membershipplans];

        articleGrid.insertAdjacentHTML('beforeend', displayedArticles.map((article) => `
            <label class="plan-option">
                <input type="radio" name="membership" value="${article.id}" data-name="${article.planname}" data-description="${article.details}" data-price="${article.price}">
                <span class="plan-topline"><span>0${article.id} / Lorem ipsum</span><span class="radio-indicator"></span></span>
                <strong>${article.planname}</strong>
                <span class="plan-description">${article.details}</span>
                <span class="plan-price">£${article.price}/month</span>
            </label>
        `).join(""));
    </script>
    <script src="js/membership.js"></script>
</body>
</html>