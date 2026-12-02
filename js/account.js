const feedFilters = Array.from(document.querySelectorAll(".feed-filter"));

feedFilters.forEach((filter) => {
    filter.addEventListener("click", () => {
        feedFilters.forEach((button) => {
            const isSelected = button === filter;
            button.classList.toggle("is-selected", isSelected);
            button.setAttribute("aria-pressed", String(isSelected));
        });
    });
});
