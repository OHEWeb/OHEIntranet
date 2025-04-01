import once from 'once';

(function (Drupal) {
  Drupal.behaviors.citizenFormsDisclaimer = {
    attach: function (context) {
      once('disclaimerModal', '.disclaimer-link', context).forEach((link) => {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          const targetUrl = link.getAttribute('href');

          const block = link.closest('.block');
          const disclaimerField = block?.querySelector('.field--name-field-disclaimer-text');
          const disclaimerText = disclaimerField ? disclaimerField.innerHTML : 'Disclaimer goes here.';

          const modal = document.createElement('div');
          modal.classList.add('disclaimer-modal-overlay');
          modal.innerHTML = `
            <div class="disclaimer-modal">
              <div class="disclaimer-text">${disclaimerText}</div>
              <label><input type="checkbox" id="agree-box"> I agree</label><br>
              <button id="disclaimer-ok" disabled>OK</button>
              <button id="disclaimer-cancel">Cancel</button>
            </div>
          `;

          document.body.appendChild(modal);

          modal.querySelector('#agree-box').addEventListener('change', function () {
            modal.querySelector('#disclaimer-ok').disabled = !this.checked;
          });

          modal.querySelector('#disclaimer-ok').addEventListener('click', function () {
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
})(Drupal);
