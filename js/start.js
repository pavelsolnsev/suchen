document.documentElement.style.setProperty('--scrollbar-width', `${window.innerWidth - document.documentElement.clientWidth}px`);

const root = document.documentElement;
root.style.setProperty("--vh", `${window.innerHeight * 0.01}px`);
window.addEventListener("resize", function () {
    let vh = window.innerHeight * 0.01;
    root.style.setProperty("--vh", `${vh}px`);
});

