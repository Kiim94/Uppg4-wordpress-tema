const menuToggle = document.querySelector(".menu-toggle");
const mainMeny = document.querySelector("#main-meny");

menuToggle.addEventListener("click", () => {
    mainMeny.classList.toggle("active");
});