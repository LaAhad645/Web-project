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

  openModalButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      const translate = typeof window.t === "function" ? window.t : function (k) { return k; };
      const titleKey = btn.getAttribute("data-title-key");
      const typeKey = btn.getAttribute("data-type-key");
      const priceKey = btn.getAttribute("data-price-key");
      const descKey = btn.getAttribute("data-desc-key");

      if (modalTitle) modalTitle.textContent = titleKey ? translate(titleKey) : (btn.getAttribute("data-title") || "Room Details");
      if (modalType) modalType.textContent = typeKey ? translate(typeKey) : (btn.getAttribute("data-type") || "Room");
      if (modalPrice) modalPrice.textContent = priceKey ? translate(priceKey) : (btn.getAttribute("data-price") || "");
      if (modalDesc) modalDesc.textContent = descKey ? translate(descKey) : (btn.getAttribute("data-desc") || "");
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

    if (stayIn.value) {
      const nextDay = new Date(stayIn.value + "T00:00:00");
      nextDay.setDate(nextDay.getDate() + 1);
      stayOut.min = nextDay.toISOString().slice(0, 10);
    }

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
