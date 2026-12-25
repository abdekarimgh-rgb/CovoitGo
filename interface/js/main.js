/* =========================================================
   CovoitGo - Script principal (Vanilla JS)
   Données fictives en attendant la connexion PHP / MySQL (PDO)
   ========================================================= */

// Données fictives des trajets (à remplacer par des requêtes PHP/MySQL)
const MOCK_TRIPS = [
  {
    id: 1,
    departure: "Rabat",
    arrival: "Casablanca",
    date: "2026-12-24",
    time: "08:30",
    price: 45,
    seatsAvailable: 3,
    totalSeats: 4,
    driver: "Youssef Benali",
    driverInitials: "YB",
    driverRating: "4.8",
    car: "Dacia Logan 2022 - Blanche",
    status: "available",
    description: "Départ devant la gare Rabat-Ville. Arrivée Casa-Voyageurs. Bagage cabine accepté."
  },
  {
    id: 2,
    departure: "Safi",
    arrival: "Marrakech",
    date: "2026-12-25",
    time: "09:00",
    price: 60,
    seatsAvailable: 2,
    totalSeats: 3,
    driver: "Salma Idrissi",
    driverInitials: "SI",
    driverRating: "4.9",
    car: "Renault Clio 5 - Grise",
    status: "available",
    description: "Trajet direct par autoroute. Musique calme, non-fumeur."
  },
  {
    id: 3,
    departure: "Rabat",
    arrival: "Fès",
    date: "2026-12-26",
    time: "14:15",
    price: 80,
    seatsAvailable: 0,
    totalSeats: 3,
    driver: "Karim Tazi",
    driverInitials: "KT",
    driverRating: "4.7",
    car: "Peugeot 208 - Noire",
    status: "full",
    description: "Pause café rapide prévue à Meknès si besoin."
  },
  {
    id: 4,
    departure: "Casablanca",
    arrival: "Rabat",
    date: "2026-12-24",
    time: "18:00",
    price: 45,
    seatsAvailable: 1,
    totalSeats: 4,
    driver: "Amina Chraibi",
    driverInitials: "AC",
    driverRating: "5.0",
    car: "Hyundai i20 - Bleue",
    status: "available",
    description: "Retour quotidien après le travail. Départ Maarif, arrivée Agdal."
  },
  {
    id: 5,
    departure: "Marrakech",
    arrival: "Casablanca",
    date: "2026-12-27",
    time: "10:30",
    price: 95,
    seatsAvailable: 2,
    totalSeats: 3,
    driver: "Omar El Fassi",
    driverInitials: "OE",
    driverRating: "4.6",
    car: "Volkswagen Golf 8 - Grise",
    status: "cancelled",
    description: "Trajet annulé pour cause d'imprévu mécanique."
  }
];

// Données fictives pour "Mes trajets publiés" (conducteur)
const MY_TRIPS = [MOCK_TRIPS[0], MOCK_TRIPS[2]];

// Données fictives pour "Mes réservations" (passager)
const MY_RESERVATIONS = [
  {
    reservationId: 101,
    trip: MOCK_TRIPS[1],
    seatsBooked: 1,
    bookingStatus: "confirmed"
  },
  {
    reservationId: 102,
    trip: MOCK_TRIPS[3],
    seatsBooked: 2,
    bookingStatus: "confirmed"
  }
];

/* ---------- Fonctions utilitaires ---------- */
function getStatusBadge(status) {
  const labels = {
    available: { text: "Disponible", cls: "badge-available" },
    full: { text: "Complet", cls: "badge-full" },
    cancelled: { text: "Annulé", cls: "badge-cancelled" }
  };
  const info = labels[status] || labels.available;
  return `<span class="badge ${info.cls}">${info.text}</span>`;
}

function showAlert(elementId, message, type = "success") {
  const box = document.getElementById(elementId);
  if (!box) return;
  box.textContent = message;
  box.className = `alert alert-${type} show`;
  box.scrollIntoView({ behavior: "smooth", block: "nearest" });
}

function formatDate(dateStr) {
  const options = { day: "2-digit", month: "short", year: "numeric" };
  return new Date(dateStr).toLocaleDateString("fr-FR", options);
}

/* ---------- Menu Mobile ---------- */
function initMobileMenu() {
  const toggleBtn = document.querySelector(".menu-toggle");
  const navWrapper = document.querySelector(".nav-wrapper");
  if (toggleBtn && navWrapper) {
    toggleBtn.addEventListener("click", () => {
      navWrapper.classList.toggle("open");
    });
  }
}

/* ---------- Génération HTML d'une carte trajet ---------- */
function createTripCardHTML(trip) {
  return `
    <article class="trip-card">
      <div>
        <div class="trip-route">
          <span>${trip.departure}</span>
          <span class="trip-arrow">→</span>
          <span>${trip.arrival}</span>
          ${getStatusBadge(trip.status)}
        </div>
        <div class="trip-meta">
          <span>📅 ${formatDate(trip.date)} à ${trip.time}</span>
          <span>💺 ${trip.seatsAvailable} / ${trip.totalSeats} place(s) disponible(s)</span>
        </div>
        <div class="trip-driver">
          <div class="avatar">${trip.driverInitials}</div>
          <span>${trip.driver} · ⭐ ${trip.driverRating}</span>
        </div>
      </div>
      <div class="trip-side">
        <div class="trip-price">${trip.price} DH <span>/ place</span></div>
        <a href="trip-details.php?id=${trip.id}" class="btn btn-primary btn-sm">Voir les détails</a>
      </div>
    </article>
  `;
}

/* ---------- Page index.php : Trajets populaires ---------- */
function renderFeaturedTrips() {
  const container = document.getElementById("featured-trips");
  if (!container) return;
  const featured = MOCK_TRIPS.filter((t) => t.status === "available").slice(0, 3);
  container.innerHTML = featured.map(createTripCardHTML).join("");
}

/* ---------- Page trips.php : Liste & Filtres ---------- */
function initTripsPage() {
  const listContainer = document.getElementById("trips-container");
  if (!listContainer) return;

  const filterForm = document.getElementById("filter-form");
  const depInput = document.getElementById("filter-departure");
  const arrInput = document.getElementById("filter-arrival");
  const dateInput = document.getElementById("filter-date");
  const statusInput = document.getElementById("filter-status");
  const countEl = document.getElementById("results-count");

  // Pré-remplir depuis les paramètres URL (depuis la barre de recherche d'accueil)
  const params = new URLSearchParams(window.location.search);
  if (params.get("departure")) depInput.value = params.get("departure");
  if (params.get("arrival")) arrInput.value = params.get("arrival");
  if (params.get("date")) dateInput.value = params.get("date");

  function applyFilters() {
    const dep = depInput.value.trim().toLowerCase();
    const arr = arrInput.value.trim().toLowerCase();
    const date = dateInput.value;
    const status = statusInput.value;

    const filtered = MOCK_TRIPS.filter((trip) => {
      const matchDep = !dep || trip.departure.toLowerCase().includes(dep);
      const matchArr = !arr || trip.arrival.toLowerCase().includes(arr);
      const matchDate = !date || trip.date === date;
      const matchStatus = !status || trip.status === status;
      return matchDep && matchArr && matchDate && matchStatus;
    });

    if (countEl) {
      countEl.textContent = `${filtered.length} trajet(s) trouvé(s)`;
    }

    if (filtered.length === 0) {
      listContainer.innerHTML = `
        <div class="empty-state">
          <h3>Aucun trajet ne correspond à votre recherche</h3>
          <p>Essayez de modifier vos filtres ou publiez votre propre trajet.</p>
        </div>
      `;
    } else {
      listContainer.innerHTML = filtered.map(createTripCardHTML).join("");
    }
  }

  if (filterForm) {
    filterForm.addEventListener("submit", (e) => {
      e.preventDefault();
      applyFilters();
    });
    filterForm.addEventListener("reset", () => {
      setTimeout(applyFilters, 10);
    });
  }

  applyFilters();
}

/* ---------- Page trip-details.php ---------- */
function initTripDetailsPage() {
  const container = document.getElementById("trip-details-content");
  if (!container) return;

  const params = new URLSearchParams(window.location.search);
  const id = parseInt(params.get("id"), 10) || 1;
  const trip = MOCK_TRIPS.find((t) => t.id === id) || MOCK_TRIPS[0];

  const isBookable = trip.status === "available" && trip.seatsAvailable > 0;

  container.innerHTML = `
    <div class="details-layout">
      <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
          <h2 style="font-size:1.6rem;">${trip.departure} <span class="trip-arrow">→</span> ${trip.arrival}</h2>
          ${getStatusBadge(trip.status)}
        </div>
        <p style="color:var(--text-muted); margin-bottom:20px;">${trip.description}</p>

        <h3>Informations du trajet</h3>
        <ul class="detail-list">
          <li><span>Date de départ</span><strong>${formatDate(trip.date)}</strong></li>
          <li><span>Heure de départ</span><strong>${trip.time}</strong></li>
          <li><span>Places disponibles</span><strong>${trip.seatsAvailable} / ${trip.totalSeats}</strong></li>
          <li><span>Véhicule</span><strong>${trip.car}</strong></li>
          <li><span>Prix par passager</span><strong style="color:var(--primary-dark);">${trip.price} DH</strong></li>
        </ul>
      </div>

      <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
          <h3>Conducteur</h3>
          <div class="trip-driver" style="margin-top:14px;">
            <div class="avatar avatar-lg">${trip.driverInitials}</div>
            <div>
              <strong style="font-size:1.05rem;">${trip.driver}</strong>
              <div style="color:var(--text-muted); font-size:0.9rem;">Note : ⭐ ${trip.driverRating} / 5</div>
            </div>
          </div>
        </div>

        <div class="card">
          <h3>Réserver ce trajet</h3>
          <div id="booking-alert" class="alert" style="margin-top:12px;"></div>
          <form id="booking-form" style="margin-top:14px;">
            <div class="form-group">
              <label for="booking-seats">Nombre de places</label>
              <input type="number" id="booking-seats" class="form-control" min="1" max="${Math.max(trip.seatsAvailable, 1)}" value="1" ${isBookable ? "" : "disabled"} />
            </div>
            <button type="submit" class="btn btn-primary btn-block" ${isBookable ? "" : "disabled"}>
              ${isBookable ? `Réserver (${trip.price} DH / place)` : "Indisponible"}
            </button>
          </form>
        </div>
      </div>
    </div>
  `;

  const bookingForm = document.getElementById("booking-form");
  if (bookingForm && isBookable) {
    bookingForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const seats = parseInt(document.getElementById("booking-seats").value, 10);
      if (seats < 1 || seats > trip.seatsAvailable) {
        showAlert("booking-alert", "Veuillez choisir un nombre de places valide.", "error");
        return;
      }
      showAlert(
        "booking-alert",
        `Réservation simulée réussie pour ${seats} place(s) (${seats * trip.price} DH). Retrouvez-la dans "Mes réservations".`,
        "success"
      );
    });
  }
}

/* ---------- Page my-trips.php ---------- */
function initMyTripsPage() {
  const container = document.getElementById("my-trips-container");
  if (!container) return;

  container.innerHTML = MY_TRIPS.map((trip) => `
    <article class="trip-card">
      <div>
        <div class="trip-route">
          <span>${trip.departure}</span>
          <span class="trip-arrow">→</span>
          <span>${trip.arrival}</span>
          ${getStatusBadge(trip.status)}
        </div>
        <div class="trip-meta">
          <span>📅 ${formatDate(trip.date)} à ${trip.time}</span>
          <span>💺 ${trip.seatsAvailable} / ${trip.totalSeats} restante(s)</span>
          <span>💰 ${trip.price} DH</span>
        </div>
      </div>
      <div class="trip-side" style="flex-direction:row; gap:8px;">
        <a href="trip-details.php?id=${trip.id}" class="btn btn-outline btn-sm">Voir</a>
        <button type="button" class="btn btn-danger btn-sm" onclick="handleCancelTrip(${trip.id})">Annuler</button>
      </div>
    </article>
  `).join("");
}

window.handleCancelTrip = function (tripId) {
  if (confirm(`Voulez-vous vraiment annuler le trajet #${tripId} ?`)) {
    showAlert("my-trips-alert", `Le trajet #${tripId} a été marqué comme annulé (simulation).`, "success");
  }
};

/* ---------- Page reservations.php ---------- */
function initReservationsPage() {
  const container = document.getElementById("reservations-container");
  if (!container) return;

  container.innerHTML = MY_RESERVATIONS.map((res) => `
    <article class="trip-card">
      <div>
        <div class="trip-route">
          <span>${res.trip.departure}</span>
          <span class="trip-arrow">→</span>
          <span>${res.trip.arrival}</span>
          <span class="badge badge-available">Confirmée</span>
        </div>
        <div class="trip-meta">
          <span>📅 ${formatDate(res.trip.date)} à ${res.trip.time}</span>
          <span>👤 Conducteur : ${res.trip.driver}</span>
          <span>💺 ${res.seatsBooked} place(s) réservée(s)</span>
        </div>
      </div>
      <div class="trip-side">
        <div class="trip-price">${res.trip.price * res.seatsBooked} DH</div>
        <button type="button" class="btn btn-danger btn-sm" onclick="handleCancelReservation(${res.reservationId})">Annuler</button>
      </div>
    </article>
  `).join("");
}

window.handleCancelReservation = function (resId) {
  if (confirm("Confirmer l'annulation de cette réservation ?")) {
    showAlert("reservations-alert", `La réservation #${resId} a été annulée (simulation).`, "success");
  }
};

/* ---------- Validation des formulaires ---------- */
function initFormsValidation() {
  // Inscription
  const registerForm = document.getElementById("register-form");
  if (registerForm) {
    registerForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = document.getElementById("reg-name").value.trim();
      const email = document.getElementById("reg-email").value.trim();
      const password = document.getElementById("reg-password").value;
      const confirmPwd = document.getElementById("reg-confirm").value;

      if (name.length < 3) {
        return showAlert("register-alert", "Le nom complet doit contenir au moins 3 caractères.", "error");
      }
      if (!email.includes("@")) {
        return showAlert("register-alert", "Veuillez saisir une adresse e-mail valide.", "error");
      }
      if (password.length < 6) {
        return showAlert("register-alert", "Le mot de passe doit contenir au moins 6 caractères.", "error");
      }
      if (password !== confirmPwd) {
        return showAlert("register-alert", "Les mots de passe ne correspondent pas.", "error");
      }

      showAlert("register-alert", "Compte créé avec succès ! Vous pouvez maintenant vous connecter.", "success");
      registerForm.reset();
    });
  }

  // Connexion
  const loginForm = document.getElementById("login-form");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = document.getElementById("login-email").value.trim();
      const password = document.getElementById("login-password").value;

      if (!email.includes("@") || password.length < 6) {
        return showAlert("login-alert", "Identifiants invalides. Vérifiez votre e-mail et mot de passe.", "error");
      }

      showAlert("login-alert", "Connexion réussie ! Redirection vers votre espace...", "success");
    });
  }

  // Publier un trajet
  const publishForm = document.getElementById("publish-form");
  if (publishForm) {
    publishForm.addEventListener("submit", (e) => {
      // e.preventDefault();
      const dep = document.getElementById("pub-departure").value.trim();
      const arr = document.getElementById("pub-arrival").value.trim();
      const price = parseFloat(document.getElementById("pub-price").value);
      const seats = parseInt(document.getElementById("pub-seats").value, 10);

      if (dep.toLowerCase() === arr.toLowerCase()) {
        return showAlert("publish-alert", "La ville de départ et d'arrivée doivent être différentes.", "error");
      }
      if (price <= 0 || seats < 1) {
        return showAlert("publish-alert", "Le prix et le nombre de places doivent être positifs.", "error");
      }

      showAlert("publish-alert", `Trajet ${dep} → ${arr} publié avec succès (simulation) !`, "success");
      publishForm.reset();
    });
  }

  // Profil
  const profileForm = document.getElementById("profile-form");
  if (profileForm) {
    profileForm.addEventListener("submit", (e) => {
      e.preventDefault();
      showAlert("profile-alert", "Vos informations personnelles ont été mises à jour (simulation).", "success");
    });
  }
}

/* ---------- Initialisation globale ---------- */
document.addEventListener("DOMContentLoaded", () => {
  initMobileMenu();
  renderFeaturedTrips();
  initTripsPage();
  initTripDetailsPage();
  initMyTripsPage();
  initReservationsPage();
  initFormsValidation();
});