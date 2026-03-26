// Smooth input focus effect
document.querySelectorAll(".form-control").forEach(input => {
    input.addEventListener("focus", () => {
        input.style.borderColor = "#4f46e5";
    });
    input.addEventListener("blur", () => {
        input.style.borderColor = "#ced4da";
    });
});