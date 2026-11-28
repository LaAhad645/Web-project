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

// Room details modal (rooms.html)
const roomModal = document.getElementById("room-modal");
const openModalButtons = document.querySelectorAll("[data-open-modal]");
const closeModalButtons = document.querySelectorAll("[data-close-modal]");

if (roomModal) {
  const modalTitle = document.getElementById("modal-room-title");
  const modalType = document.getElementById("modal-room-type");
  const modalPrice = document.getElementById("modal-room-price");
  const modalDesc = document.getElementById("modal-room-desc");

  openModalButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      if (modalTitle) modalTitle.textContent = btn.getAttribute("data-title") || "Room Details";
      if (modalType) modalType.textContent = btn.getAttribute("data-type") || "Room";
      if (modalPrice) modalPrice.textContent = btn.getAttribute("data-price") || "";
      if (modalDesc) modalDesc.textContent = btn.getAttribute("data-desc") || "";
      roomModal.classList.add("open");
    });
  });

  closeModalButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      roomModal.classList.remove("open");
    });
  });

  roomModal.addEventListener("click", function (event) {
    if (event.target === roomModal) {
      roomModal.classList.remove("open");
    }
  });
}

// Tabs (admin.html)
const tabButtons = document.querySelectorAll("[data-tab]");
const tabPanels = document.querySelectorAll("[data-panel]");

tabButtons.forEach(function (button) {
  button.addEventListener("click", function () {
    const target = button.getAttribute("data-tab");
    tabButtons.forEach(function (b) {
      b.classList.remove("active");
    });
    tabPanels.forEach(function (p) {
      p.classList.toggle("active", p.getAttribute("data-panel") === target);
    });
    button.classList.add("active");
  });
});

// Basic demo form feedback (checkout & account)
const demoForms = document.querySelectorAll("[data-demo-form]");
demoForms.forEach(function (form) {
  form.addEventListener("submit", function (event) {
    event.preventDefault();
    const noticeId = form.getAttribute("data-demo-form");
    const notice = document.getElementById(noticeId);
    if (notice) {
      notice.classList.add("show");
    }
  });
});
