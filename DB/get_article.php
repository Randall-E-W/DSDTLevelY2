<?php
    session_start();

    require('toka_connection.php');

    // console_log($_POST);

    // console_log($_SESSION['userid']);

    // console_log($_SESSION['user']['planid'])

    // echo var_dump($_SERVER['REQUEST_METHOD']);

    // echo var_dump($_GET['articleid']);

    // $set = !isset($_GET['articleid']);

    // console_log($set);

    if (isset($_GET['articleid'])) {
        $sql = $conn->prepare("SELECT * FROM articles WHERE id = ?");
        $sql->execute([$_GET['articleid']]);

        while($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            $articleinfo[] = $row;
        }

        // $articleinfo[] = $sql->fetch(PDO::FETCH_ASSOC);

        if (isset($_SESSION['user']['planid'])) {
            $articleinfo[0]['planid'] = $_SESSION['user']['planid'];
        }

        // echo var_dump($articleinfo);
        // console_log($articleinfo);
    }
    
    if (!isset($articleinfo)) {
        $articleinfo = [['id' => NULL,
                        'name' => "Oops: Something's gone wrong",
                        'category' => "",
                        'content' => '<h2>The article link you opened does not exist.</h2><br><p class="article-lead"><a href="../guide.php">Click here to return to guides.</a></p>',
                        'posterpath' => 'https://global.discourse-cdn.com/uipath/original/3X/a/0/a0b9ab43232047944ee4a03d5fc3303fba13181e.png',
                        'mediapath' => NULL,
                        'alttext' => "",
                        'calories' => "",
                        'activitytime' => "",]];
        
        // echo var_dump($articleinfo);
        // console_log($articleinfo);
    }

    console_log("Running");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f3ed">
    <title>ToKa Fitness: Healthy Living Article</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/get_article.css">
</head>
<body>
    <header class="site-header shell">
        <a class="brand" href="../index.html" aria-label="ToKa Fitness home">
            <span class="brand-name">ToKa</span><span class="brand-tag">FITNESS</span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="../index.html">Home</a>
            <a href="../about.html">About Us</a>
            <a class="is-current" href="../guide.php">Guide to Healthy Living</a>
            <a href="../plans.php">Workout and Eating Plans</a>
        </nav>
        <div class="header-actions">
            <a class="header-button header-button--orange" href="../account.php">My account</a>
            <a class="header-button header-button--dark" href="../membership.php">Start your fitness journey ↗</a>
        </div>
    </header>

    <main>
        <div class="shell article-page">
            <a class="back-link" href="../guide.php"><span aria-hidden="true">←</span> Guide to Healthy Living</a>

            <section class="article-heading" aria-labelledby="article-title">
                <p class="article-category">Lifewell Guide / ...</p>
                <h1 id="article-title">Healthy Living Article<br class="desktop-break">...</h1>
                <div class="article-byline">
                    <p>... kcal / ... session</p>
                    <span>By ToKa Fitness</span>
                </div>
            </section>

            <section class="workout-player" aria-label="30-minute beginner strength workout">
                <div class="video-frame">
                    <video id="workout-video" controls preload="none" playsinline poster="">
                        <source src="" type="video/mp4">
                        Your browser does not support HTML video.
                    </video>
                    <button class="play-workout" id="play-workout" type="button" aria-label="Play workout video">
                        <span class="play-icon" aria-hidden="true">▶</span>
                        <span>Play workout</span>
                    </button>
                </div>
                <div class="video-caption">
                    <span>...</span>
                    <span id="video-time" aria-live="off">--:--</span>
                </div>
            </section>

            <div class="article-body" id="article-body"></div>
            <a class="explore-link" href="../guide.php">Explore more in the Guide to Healthy Living <span aria-hidden="true">↗</span></a>
        </div>
    </main>

    <footer class="site-footer">
        <div class="shell">
            <div class="footer-main">
                <div class="footer-brand">
                    <a class="brand" href="../index.html"><span class="brand-name">ToKa</span><span class="brand-tag">FITNESS</span></a>
                    <p>A little movement. A stronger you.</p>
                </div>
                <div class="footer-column">
                    <h2>Explore</h2>
                    <a href="../index.html">Home</a>
                    <a href="../guide.php">Guide to Healthy Living</a>
                    <a href="../account.php">My Account</a>
                </div>
                <div class="footer-column">
                    <h2>ToKa Fitness</h2>
                    <a href="../about.html">About us</a>
                    <a href="../plans.php">Workout and Eating Plans</a>
                    <a href="../membership.php">Start your fitness journey</a>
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
    <script>
        let articleinfo = <?php echo json_encode($articleinfo); ?>;
        const categorymap = { 
            1:"Individual Exercises", 
            2:"Group Activities", 
            3:"Healthy Meals"
        };
        
        const articleContent = articleinfo[0];

        const articleCategory = document.getElementsByClassName("article-category")[0];
        const articleTitle = document.getElementById("article-title");
        const articleByline = document.getElementsByClassName("article-byline")[0];
        const workoutVideoContent = document.getElementById("workout-video");
        const videoCaption = document.getElementsByClassName("video-caption")[0];
        const articleBody = document.getElementById("article-body");
        
        articleCategory.innerHTML = 'Lifewell Guide / ' + categorymap[articleContent.category];
        articleTitle.innerHTML = 'Healthy Living Article<br class="desktop-break">' + articleContent.name;
        articleByline.innerHTML = '<p>≈' + articleContent.calories + ' kcal / ' + articleContent.activitytime + '-min session</p><span>By ToKa Fitness</span>';
        workoutVideoContent.setAttribute('poster', articleContent.posterpath);
        if (articleContent.planid == 3) {
            workoutVideoContent.innerHTML = '<source src="' + articleContent.mediapath + '" type="video/mp4">Your browser does not support HTML video.';
        };
        videoCaption.innerHTML = '<span>' + articleContent.alttext + '</span><span id="video-time" aria-live="off">--:--</span>';
        articleBody.innerHTML = articleContent.content;
    </script>
    <script src="../js/get_article.js"></script>
</body>
</html>