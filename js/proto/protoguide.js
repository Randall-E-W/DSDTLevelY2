const articles = [
    {
        category: "Fitness activities",
        time: "6 min read",
        title: "Start strong: your first strength workout",
        description: "Start with the basics and build a routine that works for you. Explore simple moves to make every training session count...",
        image: "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=85",
        alt: "Strength training with free weights"
    },
    {
        category: "Stretches",
        time: "5 min read",
        title: "A simple post-workout stretch routine",
        description: "Make a little room for your cooldown. Discover gentle stretches to explore after your workout, one easy movement at a time...",
        image: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85",
        alt: "Athletes stretching together after exercise"
    },
    {
        category: "Exercise-oriented diets",
        time: "5 min read",
        title: "Build a balanced post-workout plate",
        description: "Bring more variety to your recovery meal. Explore a colourful mix of everyday foods and ideas for your next post-workout plate...",
        image: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=85",
        alt: "A colourful balanced meal in a bowl"
    },
    {
        category: "Fitness activities",
        time: "4 min read",
        title: "Find your rhythm with outdoor running",
        description: "Take your next workout into the open air. Find inspiration for a comfortable running routine that moves at your own pace...",
        image: "https://images.unsplash.com/photo-1538805060514-97d9cc17730c?auto=format&fit=crop&w=900&q=85",
        alt: "Runner enjoying an outdoor workout"
    },
    {
        category: "Stretches",
        time: "6 min read",
        title: "Ease into yoga for everyday mobility",
        description: "Slow down and reconnect with movement. Explore approachable yoga poses and a gentle flow to add to your weekly routine...",
        image: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85",
        alt: "People practicing a gentle mobility routine"
    },
    {
        category: "Exercise-oriented diets",
        time: "4 min read",
        title: "Breakfast ideas for training days",
        description: "Start your training day with fresh ideas. From oats to fruit-filled bowls, discover simple breakfasts to fit your morning...",
        image: "https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=900&q=85",
        alt: "A bowl of oats topped with fruit"
    },
    {
        category: "Fitness activities",
        time: "5 min read",
        title: "Low-impact cardio: give cycling a go",
        description: "Change up your routine with a new ride. Explore indoor cycling, setting your pace, and making space for low-impact cardio...",
        image: "https://images.unsplash.com/photo-1541625602330-2277a4c46182?auto=format&fit=crop&w=900&q=85",
        alt: "Cyclists riding together outdoors"
    },
    {
        category: "Stretches",
        time: "5 min read",
        title: "Open up with a hip mobility flow",
        description: "Give your movement a little more attention. Explore a gentle hip-focused sequence and ways to make mobility part of your day...",
        image: "https://images.unsplash.com/photo-1562088287-bde35a1ea917?auto=format&fit=crop&w=900&q=85",
        alt: "A person practicing a lunge stretch"
    },
    {
        category: "Exercise-oriented diets",
        time: "3 min read",
        title: "Smart snacks for your next workout",
        description: "Keep your snack routine simple and varied. Explore easy options to pack in your gym bag or prepare before your next session...",
        image: "https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=900&q=85",
        alt: "Fresh ingredients for healthy snacks"
    }
];

const articleGrid = document.getElementById("article-grid");
const displayedArticles = [...articles, ...articles];

articleGrid.innerHTML = displayedArticles.map((article) => `
    <article class="article-card">
        <img src="${article.image}" alt="${article.alt}" loading="lazy">
        <div class="article-card-content">
            <div class="article-meta">
                <span>${article.category}</span>
                <span>${article.time}</span>
            </div>
            <h2>${article.title}</h2>
            <p>${article.description}</p>
            <a class="read-more" href="#">Read more <span aria-hidden="true">↗</span></a>
        </div>
    </article>
`).join("");

const categoryButtons = Array.from(document.querySelectorAll(".category-button"));

categoryButtons.forEach((button) => {
    button.addEventListener("click", () => {
        categoryButtons.forEach((categoryButton) => {
            const isSelected = categoryButton === button;
            categoryButton.classList.toggle("is-selected", isSelected);
            categoryButton.setAttribute("aria-pressed", String(isSelected));
        });
    });
});
