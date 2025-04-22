(function (Drupal, once) {
  Drupal.behaviors.citizenFormsDisclaimer = {
    attach: function (context) {
      once('disclaimerModal', '.disclaimer-link', context).forEach(function (link) {
        link.addEventListener('click', function (e) {
          var targetUrl = link.getAttribute('href');

          if (localStorage.getItem('disclaimerAccepted') === 'true') {
            // Already accepted, just go.
            return;
          }

          e.preventDefault(); // Only block if not accepted.

          var block = link.closest('.block');
          var disclaimerField = block ? block.querySelector('.field--name-field-disclaimer-text') : null;
          var disclaimerText = disclaimerField ? disclaimerField.innerHTML : '';

          var titleField = block ? block.querySelector('.disclaimer-modal-title') : null;
          var blockTitle = titleField ? titleField.innerHTML : '';

          var modal = document.createElement('div');
          modal.className = 'disclaimer-modal-overlay';
          modal.innerHTML =
            '<div class="disclaimer-modal">' +
            '<h2 class="disclaimer-modal-title block-title">' + blockTitle + '</h2>' +
            '<div class="disclaimer-text">' + disclaimerText + '</div>' +
            '<div class="js-form-type-checkbox" id="agree-check"><input type="checkbox" id="agree-box"><label for="agree-box" class="checkbox-label">Accept</label></div>' +
            '<div class="form-submit"><button id="disclaimer-ok" disabled>OK</button> ' +
            '<button id="disclaimer-cancel">Cancel</button></div>' +
            '</div>';

          // Add modal overlay to DOM
          document.body.appendChild(modal);
          // Make the modal container focusable and move focus inside the dialog
          var dialog = modal.querySelector('.disclaimer-modal');
          if (dialog) {
            dialog.setAttribute('tabindex', '-1');
            dialog.focus();
          }
          // Allow closing the modal by clicking on the backdrop (outside the dialog)
          modal.addEventListener('click', function (e) {
            if (e.target === modal) {
              modal.remove();
            }
          });

          modal.querySelector('#agree-box').addEventListener('change', function () {
            modal.querySelector('#disclaimer-ok').disabled = !this.checked;
          });

          modal.querySelector('#disclaimer-ok').addEventListener('click', function () {
            localStorage.setItem('disclaimerAccepted', 'true');
            modal.remove();
            window.location.href = targetUrl;
          });

          modal.querySelector('#disclaimer-cancel').addEventListener('click', function () {
            modal.remove();
          });
        });
      });
    }
  };
})(Drupal, once);
