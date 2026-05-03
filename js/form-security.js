(function () {
  const forms = document.querySelectorAll('form[action="submit.php"]');

  if (!forms.length) {
    return;
  }

  fetch('csrf-token.php', {
    credentials: 'same-origin'
  })
    .then((response) => {
      if (!response.ok) {
        throw new Error('Impossible de charger le token CSRF');
      }

      return response.json();
    })
    .then((payload) => {
      if (!payload || !payload.token) {
        return;
      }

      forms.forEach((form) => {
        let csrfField = form.querySelector('input[name="csrfToken"]');

        if (!csrfField) {
          csrfField = document.createElement('input');
          csrfField.type = 'hidden';
          csrfField.name = 'csrfToken';
          form.appendChild(csrfField);
        }

        csrfField.value = payload.token;
      });
    })
    .catch(() => {
      // The server-side check will block submit if token is missing.
    });
})();
