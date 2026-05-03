const form = document.getElementById("reservationForm");
const formStatus = document.getElementById("formStatus");

const fields = {
  fullname: {
    input: document.getElementById("fullname"),
    error: document.getElementById("fullnameError"),
    message: "Le nom complet est obligatoire (min 3 caracteres)."
  },
  email: {
    input: document.getElementById("email"),
    error: document.getElementById("emailError"),
    message: "Merci de saisir un email valide."
  },
  phone: {
    input: document.getElementById("phone"),
    error: document.getElementById("phoneError"),
    message: "Le telephone doit contenir entre 8 et 15 chiffres."
  },
  hotel: {
    input: document.getElementById("hotel"),
    error: document.getElementById("hotelError"),
    message: "Merci de choisir un hotel."
  },
  arrivalDate: {
    input: document.getElementById("arrivalDate"),
    error: document.getElementById("arrivalDateError"),
    message: "La date d'arrivee doit etre aujourd'hui ou plus tard."
  },
  departureDate: {
    input: document.getElementById("departureDate"),
    error: document.getElementById("departureDateError"),
    message: "La date de sortie doit etre apres la date d'arrivee."
  },
  pension: {
    input: document.getElementById("pension"),
    error: document.getElementById("pensionError"),
    message: "Merci de choisir une pension."
  },
  peopleCount: {
    input: document.getElementById("peopleCount"),
    error: document.getElementById("peopleCountError"),
    message: "Le nombre de personnes doit etre entre 1 et 12."
  },
  roomStyle: {
    input: document.getElementById("roomStyle"),
    error: document.getElementById("roomStyleError"),
    message: "Merci de choisir un style de chambre."
  }
};

function showError(fieldKey, message) {
  fields[fieldKey].error.textContent = message;
  fields[fieldKey].input.setAttribute("aria-invalid", "true");
}

function clearError(fieldKey) {
  fields[fieldKey].error.textContent = "";
  fields[fieldKey].input.removeAttribute("aria-invalid");
}

function isFutureOrToday(value) {
  if (!value) {
    return false;
  }

  const selected = new Date(value);
  const today = new Date();

  selected.setHours(0, 0, 0, 0);
  today.setHours(0, 0, 0, 0);

  return selected >= today;
}

function isAfterDate(startValue, endValue) {
  if (!startValue || !endValue) {
    return false;
  }

  const start = new Date(startValue);
  const end = new Date(endValue);

  start.setHours(0, 0, 0, 0);
  end.setHours(0, 0, 0, 0);

  return end > start;
}

function validateForm() {
  let isValid = true;

  const fullname = fields.fullname.input.value.trim();
  if (fullname.length < 3) {
    showError("fullname", fields.fullname.message);
    isValid = false;
  } else {
    clearError("fullname");
  }

  const email = fields.email.input.value.trim();
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  if (!emailRegex.test(email)) {
    showError("email", fields.email.message);
    isValid = false;
  } else {
    clearError("email");
  }

  const phone = fields.phone.input.value.trim();
  const phoneRegex = /^\d{8,15}$/;
  if (!phoneRegex.test(phone)) {
    showError("phone", fields.phone.message);
    isValid = false;
  } else {
    clearError("phone");
  }

  if (!fields.hotel.input.value.trim()) {
    showError("hotel", fields.hotel.message);
    isValid = false;
  } else {
    clearError("hotel");
  }

  const arrivalDate = fields.arrivalDate.input.value;
  if (!isFutureOrToday(arrivalDate)) {
    showError("arrivalDate", fields.arrivalDate.message);
    isValid = false;
  } else {
    clearError("arrivalDate");
  }

  const departureDate = fields.departureDate.input.value;
  if (!isAfterDate(arrivalDate, departureDate)) {
    showError("departureDate", fields.departureDate.message);
    isValid = false;
  } else {
    clearError("departureDate");
  }

  if (!fields.pension.input.value.trim()) {
    showError("pension", fields.pension.message);
    isValid = false;
  } else {
    clearError("pension");
  }

  const peopleCount = Number(fields.peopleCount.input.value);
  if (!Number.isInteger(peopleCount) || peopleCount < 1 || peopleCount > 12) {
    showError("peopleCount", fields.peopleCount.message);
    isValid = false;
  } else {
    clearError("peopleCount");
  }

  if (!fields.roomStyle.input.value.trim()) {
    showError("roomStyle", fields.roomStyle.message);
    isValid = false;
  } else {
    clearError("roomStyle");
  }

  return isValid;
}

Object.keys(fields).forEach((key) => {
  fields[key].input.addEventListener("input", () => {
    if (fields[key].error.textContent) {
      validateForm();
    }
  });

  fields[key].input.addEventListener("change", () => {
    if (fields[key].error.textContent) {
      validateForm();
    }
  });
});

form.addEventListener("submit", (event) => {
  formStatus.textContent = "";
  formStatus.className = "status";

  if (!validateForm()) {
    event.preventDefault();
    formStatus.textContent = "Le formulaire contient des erreurs. Corrige puis renvoie.";
    formStatus.classList.add("bad");
  }
});
