const planInputs = Array.from(document.querySelectorAll('input[name="membership"]'));
const selectedPlanTitle = document.getElementById("selected-plan-title");
const selectedPlanDescription = document.getElementById("selected-plan-description");
const membershipForm = document.getElementById("membership-form");
const submitMessage = document.getElementById("submit-message");

planInputs.forEach((input) => {
    input.addEventListener("change", () => {
        planInputs.forEach((planInput) => {
            planInput.closest(".plan-option").classList.toggle("is-selected", planInput.checked);
        });
        selectedPlanTitle.textContent = input.value;
        selectedPlanDescription.textContent = input.dataset.description;
    });
});

membershipForm.addEventListener("submit", (event) => {
    event.preventDefault();
    submitMessage.textContent = "This demo form does not submit or store payment details.";
});

membershipForm.addEventListener("input", () => {
    submitMessage.textContent = "";
});
