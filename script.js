const form = document.querySelector("form");
const btn = document.getElementById("btn");
const inputs = form.querySelectorAll("input");

function checkForm() {
    let allFilled = true;
    inputs.forEach(input => {
        if (input.hasAttribute("required") && input.value.trim() === "") {
            allFilled = false;
        }
    });
    btn.disabled = !allFilled;
}

inputs.forEach(input => {
    input.addEventListener("input", checkForm);
});

form.addEventListener("submit", function () {
    alert("Form submitted successfully!");
});
