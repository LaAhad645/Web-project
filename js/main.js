// Theme toggle (light / dark)
const themeToggle = document.getElementById("theme-toggle");

function updateThemeButton() {
  if (!themeToggle) return;
  const isDark = document.documentElement.getAttribute("data-theme") === "dark";
  themeToggle.textContent = isDark ? "Light Mode" : "Dark Mode";
}

updateThemeButton();

if (themeToggle) {
  themeToggle.addEventListener("click", function () {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    const nextTheme = isDark ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", nextTheme);
    try {
      localStorage.setItem("theme", nextTheme);
    } catch (e) {}
    updateThemeButton();
  });
}

// Curtain opening when arriving from login <-> signup switch
if (document.documentElement.classList.contains("curtain-start")) {
  setTimeout(function () {
    document.documentElement.classList.remove("curtain-start");
    if (window.history && window.history.replaceState) {
      window.history.replaceState(null, "", window.location.pathname);
    }
  }, 40);
}

// Curtain closing before switching between login and signup
const curtain = document.getElementById("curtain");
const switchButtons = document.querySelectorAll("[data-curtain-link]");

switchButtons.forEach(function (button) {
  button.addEventListener("click", function (event) {
    event.preventDefault();
    const target = button.getAttribute("data-curtain-link");
    if (!curtain || !target) return;

    curtain.classList.add("is-covering");
    setTimeout(function () {
      window.location.href = target + "?curtain=1";
    }, 620);
  });
});
