<?php
    require('toka_connection.php');

    $articles = 
    [
    [
        "category" => 1,
        "readtime" => 6,
        "name" => "Start strong: your first strength workout",
        "content" => "Start with the basics and build a routine that works for you. Explore simple moves to make every training session count...",
        "mediapath" => "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=85",
        "alttext" => "Strength training with free weights"
    ],
    [
        "category" => 2,
        "readtime" => 5,
        "name" => "A simple post-workout stretch routine",
        "content" => "Make a little room for your cooldown. Discover gentle stretches to explore after your workout, one easy movement at a time...",
        "mediapath" => "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85",
        "alttext" => "Athletes stretching together after exercise"
    ],
    [
        "category" => 3,
        "readtime" => 5,
        "name" => "Build a balanced post-workout plate",
        "content" => "Bring more variety to your recovery meal. Explore a colourful mix of everyday foods and ideas for your next post-workout plate...",
        "mediapath" => "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=85",
        "alttext" => "A colourful balanced meal in a bowl"
    ],
    [
        "category" => 1,
        "readtime" => 4,
        "name" => "Find your rhythm with outdoor running",
        "content" => "Take your next workout into the open air. Find inspiration for a comfortable running routine that moves at your own pace...",
        "mediapath" => "https://images.unsplash.com/photo-1538805060514-97d9cc17730c?auto=format&fit=crop&w=900&q=85",
        "alttext" => "Runner enjoying an outdoor workout"
    ],
    [
        "category" => 2,
        "readtime" => 6,
        "name" => "Ease into yoga for everyday mobility",
        "content" => "Slow down and reconnect with movement. Explore approachable yoga poses and a gentle flow to add to your weekly routine...",
        "mediapath" => "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85",
        "alttext" => "People practicing a gentle mobility routine"
    ],
    [
        "category" => 3,
        "readtime" => 4,
        "name" => "Breakfast ideas for training days",
        "content" => "Start your training day with fresh ideas. From oats to fruit-filled bowls, discover simple breakfasts to fit your morning...",
        "mediapath" => "https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=900&q=85",
        "alttext" => "A bowl of oats topped with fruit"
    ],
    [
        "category" => 1,
        "readtime" => 5,
        "name" => "Low-impact cardio: give cycling a go",
        "content" => "Change up your routine with a new ride. Explore indoor cycling, setting your pace, and making space for low-impact cardio...",
        "mediapath" => "https://images.unsplash.com/photo-1541625602330-2277a4c46182?auto=format&fit=crop&w=900&q=85",
        "alttext" => "Cyclists riding together outdoors"
    ],
    [
        "category" => 2,
        "readtime" => 5,
        "name" => "Open up with a hip mobility flow",
        "content" => "Give your movement a little more attention. Explore a gentle hip-focused sequence and ways to make mobility part of your day...",
        "mediapath" => "https://images.unsplash.com/photo-1562088287-bde35a1ea917?auto=format&fit=crop&w=900&q=85",
        "alttext" => "A person practicing a lunge stretch"
    ],
    [
        "category" => 3,
        "readtime" => 3,
        "name" => "Smart snacks for your next workout",
        "content" => "Keep your snack routine simple and varied. Explore easy options to pack in your gym bag or prepare before your next session...",
        "mediapath" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=900&q=85",
        "alttext" => "Fresh ingredients for healthy snacks"
    ]
    ];
    
    if (isset($_GET["debug"]) && $_GET["debug"] == "articles") {
        console_log($articles);
        // echo var_dump($articles);
        console_log("Debugging");
    }

    if (isset($_GET["action"]) && $_GET["action"] == "memberinsert") {
        $sql = "INSERT INTO memberships (planname, price, details) VALUES (?, ?, ?)";

        $querystat = $conn->prepare($sql);

        $querystat->execute(['Basic', 4.99, 'Lorem ipsum dolor sit amet.']);
        $querystat->execute(['Premium', 9.99, 'Consectetur adipiscing elit.']);
        $querystat->execute(['Supreme', 14.99, 'Ut enim ad minim veniam.']);

        console_log("Inserted Memberships");
    }

    if (isset($_GET["action"]) && $_GET["action"] == "staffinsert") {
        $sql = "INSERT INTO staff (name) VALUES (?)";

        $querystat = $conn->prepare($sql);

        $querystat->execute(['Maya R.']);
        $querystat->execute(['Daniel K.']);
        $querystat->execute(['John T.']);

        console_log("Inserted Staff");
    }

    if (isset($_GET["action"]) && $_GET["action"] == "articleinsert") {
        $sql = "INSERT INTO articles (category, readtime, name, content, posterpath, alttext, mediapath, calories) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $querystat = $conn->prepare($sql);
        
        foreach ($articles as $key => $guide) {
            foreach ($guide as $value) {
                $insertable[] = $value;
            }
            // console_log($insertable);
            $insertable = array_merge($insertable, ["", 1.11]);
            // console_log($insertable);
            $querystat->execute($insertable);
            $insertable = [];
        }
        // $querystat->execute(['Start strong: your first strength workout', 2, 'Start with the basics and build a routine that works for you. Explore simple moves to make every training session count...', 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=85', 'Strength training with free weights', 1.11, 6]);

        console_log("Inserted Articles");
    }

    console_log("Running");
?>