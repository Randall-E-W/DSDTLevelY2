const planInputs = Array.from(document.querySelectorAll('input[name="membership"]'));
const selectedPlanTitle = document.getElementById("selection-plan-title");
const selectedPlanDescription = document.getElementById("selection-plan-description");
const selectedPlanPrice = document.getElementById("selection-plan-price");
const membershipForm = document.getElementById("membership-form");
const submitMessage = document.getElementById("submit-message");

planInputs.forEach((input) => {
    input.addEventListener("change", () => {
        planInputs.forEach((planInput) => {
            planInput.closest(".plan-option").classList.toggle("is-selected", planInput.checked);
        });
        selectedPlanTitle.textContent = input.dataset.name;
        selectedPlanDescription.textContent = input.dataset.description;
        selectedPlanPrice.textContent = '£' + input.dataset.price + '/month';
    });
});

// membershipForm.addEventListener("submit", (event) => {
//     event.preventDefault();
//     submitMessage.textContent = "This demo form does not submit or store payment details.";
// });

membershipForm.addEventListener("input", () => {
    submitMessage.textContent = "";
});
