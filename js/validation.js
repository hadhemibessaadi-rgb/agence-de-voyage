const form = document.getElementById("contactForm");
const formStatus = document.getElementById("formStatus");

const fields = {
  fullname: {
    input: document.getElementById("fullname"),
    error: document.getElementById("fullnameError"),
    message: "Le nom complet est obligatoire."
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
  destination: {
    input: document.getElementById("destination"),
    error: document.getElementById("destinationError"),
    message: "Merci de choisir une destination."
  },
  travelDate: {
    input: document.getElementById("travelDate"),
    error: document.getElementById("travelDateError"),
    message: "La date doit etre aujourd'hui ou plus tard."
  },
  message: {
    input: document.getElementById("message"),
    error: document.getElementById("messageError"),
    message: "Le message doit contenir au moins 10 caracteres."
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

  const destination = fields.destination.input.value.trim();
  if (!destination) {
    showError("destination", fields.destination.message);
    isValid = false;
  } else {
    clearError("destination");
  }

  const travelDate = fields.travelDate.input.value;
  if (!isFutureOrToday(travelDate)) {
    showError("travelDate", fields.travelDate.message);
    isValid = false;
  } else {
    clearError("travelDate");
  }

  const message = fields.message.input.value.trim();
  if (message.length < 10) {
    showError("message", fields.message.message);
    isValid = false;
  } else {
    clearError("message");
  }

  return isValid;
}

Object.keys(fields).forEach((key) => {
  fields[key].input.addEventListener("input", () => {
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
