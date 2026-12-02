// const articles = [
//     {
//         category: "Fitness activities",
//         readtime: "6 min read",
//         name: "Start strong: your first strength workout",
//         content: "Start with the basics and build a routine that works for you. Explore simple moves to make every training session count...",
//         mediapath: "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=900&q=85",
//         alttext: "Strength training with free weights"
//     },
//     {
//         category: "Stretches",
//         readtime: "5 min read",
//         name: "A simple post-workout stretch routine",
//         content: "Make a little room for your cooldown. Discover gentle stretches to explore after your workout, one easy movement at a time...",
//         mediapath: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85",
//         alttext: "Athletes stretching together after exercise"
//     },
//     {
//         category: "Exercise-oriented diets",
//         readtime: "5 min read",
//         name: "Build a balanced post-workout plate",
//         content: "Bring more variety to your recovery meal. Explore a colourful mix of everyday foods and ideas for your next post-workout plate...",
//         mediapath: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=85",
//         alttext: "A colourful balanced meal in a bowl"
//     },
//     {
//         category: "Fitness activities",
//         readtime: "4 min read",
//         name: "Find your rhythm with outdoor running",
//         content: "Take your next workout into the open air. Find inspiration for a comfortable running routine that moves at your own pace...",
//         mediapath: "https://images.unsplash.com/photo-1538805060514-97d9cc17730c?auto=format&fit=crop&w=900&q=85",
//         alttext: "Runner enjoying an outdoor workout"
//     },
//     {
//         category: "Stretches",
//         readtime: "6 min read",
//         name: "Ease into yoga for everyday mobility",
//         content: "Slow down and reconnect with movement. Explore approachable yoga poses and a gentle flow to add to your weekly routine...",
//         mediapath: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=85",
//         alttext: "People practicing a gentle mobility routine"
//     },
//     {
//         category: "Exercise-oriented diets",
//         readtime: "4 min read",
//         name: "Breakfast ideas for training days",
//         content: "Start your training day with fresh ideas. From oats to fruit-filled bowls, discover simple breakfasts to fit your morning...",
//         mediapath: "https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=900&q=85",
//         alttext: "A bowl of oats topped with fruit"
//     },
//     {
//         category: "Fitness activities",
//         readtime: "5 min read",
//         name: "Low-impact cardio: give cycling a go",
//         content: "Change up your routine with a new ride. Explore indoor cycling, setting your pace, and making space for low-impact cardio...",
//         mediapath: "https://images.unsplash.com/photo-1541625602330-2277a4c46182?auto=format&fit=crop&w=900&q=85",
//         alttext: "Cyclists riding together outdoors"
//     },
//     {
//         category: "Stretches",
//         readtime: "5 min read",
//         name: "Open up with a hip mobility flow",
//         content: "Give your movement a little more attention. Explore a gentle hip-focused sequence and ways to make mobility part of your day...",
//         mediapath: "https://images.unsplash.com/photo-1562088287-bde35a1ea917?auto=format&fit=crop&w=900&q=85",
//         alttext: "A person practicing a lunge stretch"
//     },
//     {
//         category: "Exercise-oriented diets",
//         readtime: "3 min read",
//         name: "Smart snacks for your next workout",
//         content: "Keep your snack routine simple and varied. Explore easy options to pack in your gym bag or prepare before your next session...",
//         mediapath: "https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=900&q=85",
//         alttext: "Fresh ingredients for healthy snacks"
//     }
// ];

// const articleGrid = document.getElementById("article-grid");
// const displayedArticles = [...articles];

// articleGrid.innerHTML = displayedArticles.map((article) => `
//     <article class="article-card">
//         <img src="${article.mediapath}" alt="${article.alttext}" loading="lazy">
//         <div class="article-card-content">
//             <div class="article-meta">
//                 <span>${article.category}</span>
//                 <span>${article.readtime}</span>
//             </div>
//             <h2>${article.name}</h2>
//             <p>${article.content}</p>
//             <a class="read-more" href="#">Read more <span aria-hidden="true">↗</span></a>
//         </div>
//     </article>
// `).join("");
// // `);

const categoryButtons = Array.from(document.querySelectorAll(".category-button"));
const articleCards = Array.from(document.querySelectorAll(".article-card"));
const displayedArticleCount = document.getElementById("article-count");

categoryButtons.forEach((button) => {
    button.addEventListener("click", () => {
        const selectedCategory = button.textContent.trim();
        let visibleArticleCount = 0;

        categoryButtons.forEach((categoryButton) => {
            const isSelected = categoryButton === button;
            categoryButton.classList.toggle("is-selected", isSelected);
            categoryButton.setAttribute("aria-pressed", String(isSelected));
        });

        articleCards.forEach((articleCard) => {
            const articleCategory = articleCard.querySelector(".article-meta span").textContent.trim();
            // console.log(articleCategory);
            const isVisible = selectedCategory === "All Articles" || articleCategory === selectedCategory;
            // console.log(isVisible);

            articleCard.hidden = !isVisible;
            articleCard.style.display = isVisible ? "" : "none";
            if (isVisible) {
                visibleArticleCount += 1;
            }
        });

        displayedArticleCount.textContent = `${visibleArticleCount} ARTICLES`;
    });
});
