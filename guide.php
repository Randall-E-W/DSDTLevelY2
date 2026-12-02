<?php
    session_start();

    require('DB/toka_connection.php');

    // console_log($_POST);

    // console_log($_SESSION['user']['userid']);

    // console_log($_SESSION['referer']);

    $sql = "select * from articles";

    $read = $conn->query($sql);

    while($row = $read->fetch(PDO::FETCH_ASSOC)) {
        $articles[] = $row;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f3ed">
    <title>ToKa Fitness: Guide to Healthy Living</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/guide.css">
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
        <section class="guide-intro shell" id="guide">
            <h1>Guide to<br>healthy living</h1>
            <p>Move with purpose. Fuel your progress.<br>Explore fresh ideas for fitness, stretching,<br>and eating well around your workouts.</p>
        </section>

        <section class="article-section shell" aria-label="Healthy living articles">
            <div class="category-bar">
                <div class="category-options" role="group" aria-label="Article categories">
                    <button class="category-button is-selected" type="button" aria-pressed="true">All Articles</button>
                    <button class="category-button" type="button" aria-pressed="false">Group Activities</button>
                    <button class="category-button" type="button" aria-pressed="false">Individual Exercises</button>
                    <button class="category-button" type="button" aria-pressed="false">Healthy Meals</button>
                </div>
                <span class="article-count" id="article-count"></span>
            </div>
            <div class="article-grid" id="article-grid" aria-live="polite"></div>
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
    <script>
        let articles = <?php echo json_encode($articles); ?>;
        const categorymap = { 
            1:"Individual Exercises", 
            2:"Group Activities", 
            3:"Healthy Meals"
        };
        
        const articleGrid = document.getElementById("article-grid");
        const articleCount = document.getElementById("article-count");
        const displayedArticles = [...articles];

        function escapeHtml(unsafe) {
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        displayedArticles.forEach(article => {
            article.category = categorymap[article.category];
        });

        displayedArticles.forEach(article => {
            article.content = escapeHtml(article.content).slice(87);
        });
        
        articleGrid.innerHTML = displayedArticles.map((article) => `
            <article class="article-card">
                <img src="${article.posterpath}" alt="${article.alttext}" loading="lazy">
                <div class="article-card-content">
                    <div class="article-meta">
                        <span>${article.category}</span>
                        <span>${article.calories} Calories</span>
                    </div>
                    <h2>${article.name}</h2>
                    <p>${article.content}</p>
                    <div class="article-footer">
                        <a class="read-more" href="DB/get_article.php?articleid=${article.id}">Read more <span aria-hidden="true">↗</span></a>
                        <span>${article.activitytime} minutes</span>
                    </div>
                </div>
            </article>
        `).join("");

        articleCount.textContent = displayedArticles.length + ' ARTICLES';
    </script>
    <script src="js/guide.js"></script>
</body>
</html>