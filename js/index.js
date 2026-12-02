        const articles = [
            {
                title: "Build your<br>strength.",
                category: "Strength training",
                description: "Big goals start with small reps. Discover the strength workout that moves you forward.",
                time: "4 min read",
                image: "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=1400&q=85",
                alt: "Athlete training with free weights in a gym"
            },
            {
                title: "Find your<br>balance.",
                category: "Mobility",
                description: "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Find a little more room to move, one mindful moment at a time.",
                time: "5 min read",
                image: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1400&q=85",
                alt: "Athlete practicing a balance and mobility exercise"
            },
            {
                title: "Run your<br>own race.",
                category: "Cardio",
                description: "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lace up, find your pace, and enjoy every step along the way.",
                time: "6 min read",
                image: "https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&w=1400&q=85",
                alt: "Runner moving along a trail"
            }
        ];

        const choices = Array.from(document.querySelectorAll(".article-choice"));
        let activeArticle = 0;

        function showArticle(index) {
            activeArticle = (index + articles.length) % articles.length;
            const article = articles[activeArticle];

            document.getElementById("article-number").textContent = String(activeArticle + 1).padStart(2, "0");
            document.getElementById("article-title").innerHTML = article.title;
            document.getElementById("article-category").textContent = article.category;
            document.getElementById("article-description").textContent = article.description;
            document.getElementById("article-time").textContent = article.time;

            const heroImage = document.getElementById("hero-image");
            heroImage.src = article.image;
            heroImage.alt = article.alt;

            choices.forEach((choice, choiceIndex) => {
                const isActive = choiceIndex === activeArticle;
                choice.classList.toggle("is-active", isActive);
                choice.setAttribute("aria-selected", String(isActive));
            });
        }

        choices.forEach((choice) => {
            choice.addEventListener("click", () => showArticle(Number(choice.dataset.article)));
        });
        document.getElementById("previous-article").addEventListener("click", () => showArticle(activeArticle - 1));
        document.getElementById("next-article").addEventListener("click", () => showArticle(activeArticle + 1));
