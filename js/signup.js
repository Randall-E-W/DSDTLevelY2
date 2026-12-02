// const signupForm = document.querySelector("#signup-form");
const signupPassword = document.querySelector("#signup-password");
const confirmPassword = document.querySelector("#confirm-password");
// const signupFeedback = document.querySelector("#signup-feedback");
// const loginForm = document.querySelector("#login-form");
// const loginFeedback = document.querySelector("#login-feedback");

function validatePasswordMatch() {
    confirmPassword.setCustomValidity(
        confirmPassword.value && confirmPassword.value !== signupPassword.value
            ? "Passwords do not match."
            : ""
    );
}

signupPassword.addEventListener("input", validatePasswordMatch);
confirmPassword.addEventListener("input", validatePasswordMatch);

// signupForm.addEventListener("submit", (event) => {
//     event.preventDefault();
//     signupFeedback.textContent = "Your details are valid. Account creation is not connected.";
// });

// loginForm.addEventListener("submit", (event) => {
//     event.preventDefault();
//     loginFeedback.textContent = "Your details are valid. Login is not connected.";
// });
