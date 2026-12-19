const themeToggle = document.getElementById("theme-toggle");


const sunIcon = `
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <circle cx="12" cy="12" r="4"></circle>
    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path>
  </svg>`;

const moonIcon = `
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
  </svg>`;

function updateThemeButton() {
  if (!themeToggle) return;
  const isDark = document.documentElement.getAttribute("data-theme") === "dark";
  themeToggle.innerHTML = isDark ? sunIcon : moonIcon;
  const label = typeof window.t === "function"
    ? window.t(isDark ? "theme.toLight" : "theme.toDark")
    : (isDark ? "Light Mode" : "Dark Mode");
  themeToggle.setAttribute("aria-label", label);
  themeToggle.title = label;
}

window.updateThemeButton = updateThemeButton;

updateThemeButton();

if (themeToggle) {
  themeToggle.addEventListener("click", function () {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    const nextTheme = isDark ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", nextTheme);
    try {
      localStorage.setItem("theme", nextTheme);
    } catch (e) { }
    updateThemeButton();
  });
}

if (document.documentElement.classList.contains("curtain-start")) {
  setTimeout(function () {
    document.documentElement.classList.remove("curtain-start");
    if (window.history && window.history.replaceState) {
      window.history.replaceState(null, "", window.location.pathname);
    }
  }, 40);
}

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

const roomModal = document.getElementById("room-modal");
const openModalButtons = document.querySelectorAll("[data-open-modal]");
const closeModalButtons = document.querySelectorAll("[data-close-modal]");

if (roomModal) {
  const modalTitle = document.getElementById("modal-room-title");
  const modalType = document.getElementById("modal-room-type");
  const modalPrice = document.getElementById("modal-room-price");
  const modalDesc = document.getElementById("modal-room-desc");
  const modalBook = document.getElementById("modal-book");

  openModalButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      const translate = typeof window.t === "function" ? window.t : function (k) { return k; };
      modalTitle.textContent = translate(btn.getAttribute("data-title-key"));
      modalType.textContent = translate(btn.getAttribute("data-type-key"));
      modalPrice.textContent = btn.getAttribute("data-price") + " " + translate("rooms.perNight");
      modalDesc.textContent = translate(btn.getAttribute("data-desc-key"));
      modalBook.href = "checkout.php?room=" + btn.getAttribute("data-room");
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

const roomsGrid = document.getElementById("rooms-grid");
const filterType = document.getElementById("filter-type");
const filterGuests = document.getElementById("filter-guests");
const sortRooms = document.getElementById("sort-rooms");

if (roomsGrid && filterType && filterGuests && sortRooms) {
  const originalCards = [];
  for (let i = 0; i < roomsGrid.children.length; i++) {
    originalCards.push(roomsGrid.children[i]);
  }

  function updateRooms() {
    const selectedType = filterType.value;
    const selectedGuests = filterGuests.value;
    const selectedSort = sortRooms.value;

    const cardsToShow = originalCards.slice();

    if (selectedSort === "price-low") {
      cardsToShow.sort(function (a, b) {
        return Number(a.getAttribute("data-price")) - Number(b.getAttribute("data-price"));
      });
    } else if (selectedSort === "price-high") {
      cardsToShow.sort(function (a, b) {
        return Number(b.getAttribute("data-price")) - Number(a.getAttribute("data-price"));
      });
    }

    for (let i = 0; i < cardsToShow.length; i++) {
      const card = cardsToShow[i];
      const cardType = card.getAttribute("data-type");
      const cardGuests = Number(card.getAttribute("data-guests"));

      const matchesType = (selectedType === "all") || (cardType === selectedType);
      const matchesGuests = (selectedGuests === "any") || (cardGuests <= Number(selectedGuests));

      if (matchesType && matchesGuests) {
        card.style.display = "";
      } else {
        card.style.display = "none";
      }

      roomsGrid.appendChild(card);
    }
  }

  filterType.addEventListener("change", updateRooms);
  filterGuests.addEventListener("change", updateRooms);
  sortRooms.addEventListener("change", updateRooms);
}

const dropdowns = document.querySelectorAll("[data-dropdown]");

for (let i = 0; i < dropdowns.length; i++) {
  const dropdown = dropdowns[i];
  const toggleBtn = dropdown.querySelector("[data-dropdown-toggle]");
  if (!toggleBtn) continue;

  toggleBtn.addEventListener("click", function (event) {
    event.stopPropagation();
    const isOpen = dropdown.classList.contains("open");

    for (let j = 0; j < dropdowns.length; j++) {
      dropdowns[j].classList.remove("open");
    }

    if (!isOpen) {
      dropdown.classList.add("open");
    }
  });
}

document.addEventListener("click", function () {
  for (let i = 0; i < dropdowns.length; i++) {
    dropdowns[i].classList.remove("open");
  }
});

const checkoutForm = document.getElementById("checkout-form");

if (checkoutForm) {
  const stayIn = document.getElementById("stay-in");
  const stayOut = document.getElementById("stay-out");
  const roomChoice = document.getElementById("room-choice");
  const sumRoom = document.getElementById("sum-room");
  const sumNights = document.getElementById("sum-nights");
  const sumRate = document.getElementById("sum-rate");
  const sumTotal = document.getElementById("sum-total");

  function updateSummary() {
    const option = roomChoice.options[roomChoice.selectedIndex];
    const price = option ? Number(option.getAttribute("data-price")) : 0;
    sumRoom.textContent = option ? option.getAttribute("data-name") : "-";

    let nights = 0;
    if (stayIn.value && stayOut.value) {
      nights = Math.round((new Date(stayOut.value + "T00:00:00") - new Date(stayIn.value + "T00:00:00")) / 86400000);
    }

    if (nights > 0) {
      sumNights.textContent = nights + (nights === 1 ? " night" : " nights");
      sumRate.textContent = "$" + price + " x " + nights;
      sumTotal.textContent = "$" + (price * nights).toLocaleString("en-US");
    } else {
      sumNights.textContent = "-";
      sumRate.textContent = "$" + price + " / night";
      sumTotal.textContent = "-";
    }
  }

  stayIn.addEventListener("change", updateSummary);
  stayOut.addEventListener("change", updateSummary);
  roomChoice.addEventListener("change", updateSummary);
  updateSummary();
}

const eyeIcon = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
const eyeOffIcon = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a17.4 17.4 0 0 1-3.2 4.2"/><path d="M6.6 6.6A17.6 17.6 0 0 0 2 12s3.5 7 10 7a9.9 9.9 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>';

document.querySelectorAll('input[type="password"]').forEach(function (input) {
  const wrap = document.createElement("span");
  wrap.className = "password-wrap";
  input.parentNode.insertBefore(wrap, input);
  wrap.appendChild(input);

  const toggle = document.createElement("button");
  toggle.type = "button";
  toggle.className = "password-toggle";
  wrap.appendChild(toggle);

  function update() {
    const shown = input.type === "text";
    const translate = typeof window.t === "function" ? window.t : function (k) { return k; };
    toggle.innerHTML = shown ? eyeOffIcon : eyeIcon;
    toggle.setAttribute("aria-label", translate(shown ? "form.hidePassword" : "form.showPassword"));
    toggle.title = toggle.getAttribute("aria-label");
    toggle.setAttribute("aria-pressed", shown ? "true" : "false");
  }

  toggle.addEventListener("click", function () {
    input.type = input.type === "password" ? "text" : "password";
    update();
    input.focus();
  });

  update();
  const langButton = document.getElementById("lang-toggle");
  if (langButton) langButton.addEventListener("click", update);
});

function toDateText(date) {
  return date.getFullYear() + "-" + String(date.getMonth() + 1).padStart(2, "0") + "-" + String(date.getDate()).padStart(2, "0");
}

const todayText = toDateText(new Date());

document.querySelectorAll('input[type="date"]').forEach(function (input) {
  if (!input.min || input.min < todayText) input.min = todayText;

  function openCalendar() {
    try {
      input.showPicker();
    } catch (e) { }
  }

  input.addEventListener("click", openCalendar);
  input.addEventListener("keydown", function (event) {
    if (event.key === "Tab") return;
    event.preventDefault();
    if (event.key === "Enter" || event.key === " ") openCalendar();
  });
  input.addEventListener("paste", function (event) {
    event.preventDefault();
  });
  input.addEventListener("change", function () {
    if (input.value && input.value < input.min) input.value = "";
  });

  const start = document.getElementById(input.getAttribute("data-after"));
  if (start) {
    function followStart() {
      const nextDay = new Date((start.value || todayText) + "T00:00:00");
      nextDay.setDate(nextDay.getDate() + 1);
      input.min = toDateText(nextDay);
      if (input.value && input.value < input.min) {
        input.value = "";
        input.dispatchEvent(new Event("change"));
      }
    }
    start.addEventListener("change", followStart);
    followStart();
  }
});
