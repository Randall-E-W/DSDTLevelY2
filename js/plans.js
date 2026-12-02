const days = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
const times = ["07:00", "08:00", "09:00", "10:00", "11:00", "12:00", "13:00", "14:00"];
const trainerOptions = [
    { value: "", label: "Select trainer" },
    { value: "Maya R.", label: "Maya R." },
    { value: "Daniel K.", label: "Daniel K." },
    { value: "none", label: "No trainer" },
    { value: "not-required", label: "Not required" }
];

const activities = [
    {
        day: "Mon", time: "07:00", trainer: "Maya R.",
        category: "Fitness activities",
        title: "Start strong: your first strength workout",
        image: "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=400&q=80",
        alt: "Strength training with free weights"
    },
    {
        day: "Sun", time: "08:00", trainer: "Daniel K.",
        category: "Stretches",
        title: "Open up with a hip mobility flow",
        image: "https://images.unsplash.com/photo-1562088287-bde35a1ea917?auto=format&fit=crop&w=400&q=80",
        alt: "A person practicing a lunge stretch"
    },
    {
        day: "Tue", time: "09:00", trainer: "Daniel K.",
        category: "Fitness activities",
        title: "Low-impact cardio: give cycling a go",
        image: "https://images.unsplash.com/photo-1541625602330-2277a4c46182?auto=format&fit=crop&w=400&q=80",
        alt: "Cyclists riding together outdoors"
    },
    {
        day: "Sat", time: "10:00", trainer: "none",
        category: "Fitness activities",
        title: "Low-impact cardio: give cycling a go",
        image: "https://images.unsplash.com/photo-1541625602330-2277a4c46182?auto=format&fit=crop&w=400&q=80",
        alt: "Cyclists riding together outdoors"
    },
    {
        day: "Wed", time: "09:00", trainer: "none",
        category: "Stretches",
        title: "Ease into yoga for everyday mobility",
        image: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=400&q=80",
        alt: "People practicing a gentle mobility routine"
    },
    {
        day: "Mon", time: "12:00", trainer: "not-required",
        category: "Nutrition",
        title: "Build a balanced post-workout plate",
        image: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80",
        alt: "A colourful balanced meal in a bowl"
    },
    {
        day: "Thu", time: "11:00", trainer: "Maya R.",
        category: "Fitness activities",
        title: "Find your rhythm with outdoor running",
        image: "https://images.unsplash.com/photo-1538805060514-97d9cc17730c?auto=format&fit=crop&w=400&q=80",
        alt: "Runner enjoying an outdoor workout"
    },
    {
        day: "Wed", time: "14:00", trainer: "not-required",
        category: "Nutrition",
        title: "Smart snacks for your next workout",
        image: "https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=400&q=80",
        alt: "Fresh ingredients for healthy snacks"
    },
    {
        day: "Fri", time: "13:00", trainer: "",
        category: "Stretches",
        title: "A simple post-workout stretch routine",
        image: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=400&q=80",
        alt: "Athletes stretching together after exercise"
    }
];

const weekGrid = document.getElementById("week-grid");
const cellMap = new Map();

function addGridItem(className, content, column, row) {
    const item = document.createElement("div");
    item.className = className;
    item.style.gridColumn = String(column);
    item.style.gridRow = String(row);
    item.innerHTML = content;
    weekGrid.append(item);
    return item;
}

addGridItem("time-heading", "Time", 1, 1);
days.forEach((day, index) => {
    addGridItem(`day-heading${day === "Wed" ? " is-current" : ""}`, day, index + 2, 1);
});

times.forEach((time, timeIndex) => {
    const row = timeIndex + 2;
    addGridItem("time-label", time, 1, row);
    days.forEach((day, dayIndex) => {
        const cell = document.createElement("div");
        cell.className = "calendar-cell";
        cell.style.gridColumn = String(dayIndex + 2);
        cell.style.gridRow = String(row);
        cell.dataset.day = day;
        cell.dataset.time = time;

        const hitArea = document.createElement("button");
        hitArea.className = "cell-hitarea";
        hitArea.type = "button";
        hitArea.setAttribute("aria-label", `Select ${day} at ${time}`);
        hitArea.addEventListener("click", () => selectCell(cell));
        cell.append(hitArea);
        weekGrid.append(cell);
        cellMap.set(`${day}-${time}`, cell);
    });
});

function addTimeBlock(day, startTime, duration, endTime) {
    const column = days.indexOf(day) + 2;
    const row = times.indexOf(startTime) + 2;
    addGridItem(
        "time-block",
        `<span>${startTime}–${endTime} · ${duration} h</span><span class="time-block-end">Ends ${endTime}</span>`,
        column,
        `${row} / span ${duration}`
    );
}

addTimeBlock("Tue", "08:00", 3, "11:00");
addTimeBlock("Thu", "10:00", 3, "13:00");
addTimeBlock("Sat", "09:00", 3, "12:00");

activities.forEach((activity) => {
    const column = days.indexOf(activity.day) + 2;
    const row = times.indexOf(activity.time) + 2;
    const card = document.createElement("article");
    card.className = "activity-card";
    card.style.gridColumn = String(column);
    card.style.gridRow = String(row);
    card.innerHTML = `
        <label class="trainer-label" for="trainer-${activity.day}-${activity.time}">Personal trainer</label>
        <select class="trainer-select${activity.trainer ? "" : " needs-trainer"}" id="trainer-${activity.day}-${activity.time}" aria-label="Personal trainer for ${activity.title}">
            ${trainerOptions.map((option) => `<option value="${option.value}"${option.value === activity.trainer ? " selected" : ""}>${option.label}</option>`).join("")}
        </select>
        <img src="${activity.image}" alt="${activity.alt}" loading="lazy">
        <span class="activity-category">${activity.category}</span>
        <h3>${activity.title}</h3>
        <a class="activity-read" href="#">Read more <span aria-hidden="true">↗</span></a>
    `;
    card.querySelector(".trainer-select").addEventListener("change", (event) => {
        event.currentTarget.classList.toggle("needs-trainer", event.currentTarget.value === "");
    });
    weekGrid.append(card);
});

function selectCell(cell) {
    document.querySelectorAll(".calendar-cell.is-selected").forEach((selectedCell) => {
        selectedCell.classList.remove("is-selected");
        selectedCell.querySelector(".add-activity-highlight")?.remove();
    });

    cell.classList.add("is-selected");
    const highlight = document.createElement("div");
    highlight.className = "add-activity-highlight";
    highlight.innerHTML = `
        <span class="selected-time">${cell.dataset.day} - ${cell.dataset.time}</span>
        <button class="add-activity-action" type="button">＋ Add activity</button>
        <p class="add-activity-help">Still planning this? Add an activity when your week is ready.</p>
        <span class="highlight-category">Eating</span>
    `;
    cell.append(highlight);
}

// selectCell(cellMap.get("Thu-14:00"));
