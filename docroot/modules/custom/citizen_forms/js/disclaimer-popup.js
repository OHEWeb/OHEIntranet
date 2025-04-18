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
            '<div class="disclaimer-modal-title">' + blockTitle + '</div>' +
            '<div class="disclaimer-text">' + disclaimerText + '</div>' +
            '<label><input type="checkbox" id="agree-box"> Accept</label><br>' +
            '<button id="disclaimer-ok" disabled>OK</button> ' +
            '<button id="disclaimer-cancel">Cancel</button>' +
            '</div>';

          document.body.appendChild(modal);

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
