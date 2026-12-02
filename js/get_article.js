// const articleBody = document.getElementById("article-body");
const workoutVideo = document.getElementById("workout-video");
const playWorkoutButton = document.getElementById("play-workout");
const videoTime = document.getElementById("video-time");

// const articleContent = `
//     <article class="article-copy">
//         <p class="article-lead">Start with the basics and build a routine that works for you. Explore simple moves to make every training session count.</p>

//         <h2>Build a foundation, one rep at a time.</h2>
//         <p>Starting strength training doesn't have to mean doing everything at once. Begin with a few familiar movements, a comfortable pace, and enough space to move freely. This sample session brings together a gentle warm-up, simple full-body exercises, and a short cooldown. The aim is to get comfortable with the basics and leave room to build your routine over time.</p>

//         <h2>A simple 30-minute session</h2>
//         <p>Set aside a little time, keep some water nearby, and choose light weights or bodyweight movements that feel manageable.</p>

//         <ol class="workout-steps">
//             <li class="workout-step">
//                 <span class="step-number">01</span>
//                 <h3>Warm up</h3>
//                 <span class="step-duration">5 min</span>
//                 <p>March in place, roll your shoulders, and ease into gentle movement.</p>
//             </li>
//             <li class="workout-step">
//                 <span class="step-number">02</span>
//                 <h3>Explore the basics</h3>
//                 <span class="step-duration">20 min</span>
//                 <p>Try controlled squats, light dumbbell rows, and comfortable rest breaks.</p>
//             </li>
//             <li class="workout-step">
//                 <span class="step-number">03</span>
//                 <h3>Cool down</h3>
//                 <span class="step-duration">5 min</span>
//                 <p>Slow your breathing and finish with a few easy, unforced stretches.</p>
//             </li>
//         </ol>

//         <h2>Keep the pace yours.</h2>
//         <p>Focus on smooth, comfortable movement rather than rushing through repetitions. Take a break whenever you need one and stop if a movement causes pain. Make a note of what felt right, then use that as your starting point next time. A routine you can return to matters more than a perfect first workout.</p>
//     </article>

//     <aside class="article-sidebar" aria-label="Workout details">
//         <section class="glance-card">
//             <h2>Workout at a glance</h2>
//             <dl class="glance-list">
//                 <div><dt>Session length</dt><dd>30 minutes</dd></div>
//                 <div><dt>Level</dt><dd>Beginner</dd></div>
//                 <div><dt>Equipment</dt><dd>Light dumbbells + mat</dd></div>
//                 <div><dt>Estimated calories used</dt><dd class="calories">≈150 kcal per session</dd></div>
//             </dl>
//             <p class="glance-note">Illustrative calorie estimate for this session. Actual energy use varies with body size, effort, and duration.</p>
//         </section>

//         <section class="progress-card">
//             <h2>Progress<br>over perfect.</h2>
//             <p>Find a pace you can come back to. A little consistency is a strong place to start.</p>
//         </section>
//     </aside>
// `;

// articleBody.innerHTML = articleContent;

function formatTime(seconds, roundUp = false) {
    if (!Number.isFinite(seconds)) {
        return "--:--";
    }

    const wholeSeconds = roundUp ? Math.ceil(seconds) : Math.floor(seconds);
    const minutes = Math.floor(wholeSeconds / 60);
    const remainingSeconds = wholeSeconds % 60;

    return `${String(minutes).padStart(2, "0")}:${String(remainingSeconds).padStart(2, "0")}`;
}

function updateVideoTime() {
    videoTime.textContent = workoutVideo.currentTime > 0 || !workoutVideo.paused
        ? formatTime(workoutVideo.currentTime)
        : formatTime(workoutVideo.duration, true);
}

workoutVideo.addEventListener("loadedmetadata", updateVideoTime);
workoutVideo.addEventListener("durationchange", updateVideoTime);
workoutVideo.addEventListener("timeupdate", updateVideoTime);
workoutVideo.addEventListener("play", () => {
    playWorkoutButton.hidden = true;
    updateVideoTime();
});
workoutVideo.addEventListener("ended", updateVideoTime);
workoutVideo.addEventListener("pause", updateVideoTime);

playWorkoutButton.addEventListener("click", async () => {
    try {
        await workoutVideo.play();
    } catch (error) {
        console.error("Unable to play the workout video.", error);
    }
});

updateVideoTime();