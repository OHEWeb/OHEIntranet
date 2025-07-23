(function ($, Drupal, once) {

  // NOTE: Need jQuery because of select2.

  /* USER LOGIN PASSWORD SHOW
  ------------------------------------ */
  Drupal.behaviors.userLogin = {
    attach: function (context, settings) {
      once('showPass', '#user-login-form', context).forEach(login => {

        const showPasswordButton = login.querySelector('.show-password');
        const passwordInput = document.getElementById('edit-pass');

        showPasswordButton.addEventListener('click', function (e) {
          e.preventDefault();

          if (showPasswordButton.classList.contains('show')) {
            showPasswordButton.classList.remove('show');
            showPasswordButton.textContent = 'Show';
            passwordInput.type = 'password';
          } else {
            showPasswordButton.classList.add('show');
            showPasswordButton.textContent = 'Hide';
            passwordInput.type = 'text';
          }
        });

      });
    }
  };

  /* SELECT 2
  ------------------------------------ */
  Drupal.behaviors.select2 = {
    attach: function (context, settings) {
      once('selects', 'select', context).forEach(() => {

        // Helper function to mimic jQuery's $(document).ready().
        function documentReady(callback) {
          if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
          } else {
            callback();
          }
        }

        // Function to initialize Select2 on select elements.
        function initializeSelect2(selector) {
          document.querySelectorAll(selector).forEach(function (select) {
            $(select).select2({
              placeholder: 'Select an option'
            });
            // Select2 adds a redundant title attribute to the rendered spans
            // that matches the enveloped text. This makes accessibility
            // checkers upset, and can make screen readers repeat themselves.
            // This bug is over 10 years old.
            $(".select2-selection__rendered").removeAttr('title');
          });
        }

        // Function to update accessibility attributes for Select2 search
        // fields.
        function updateSelect2Accessibility() {
          // Set the searchfield itself to be labelled the same as the label for
          // the field.
          document.querySelectorAll('.select2-search__field').forEach(function (searchField) {
            const label = searchField.closest('.select2-container').previousElementSibling.innerText;
            searchField.setAttribute('aria-label', label);
            searchField.removeAttribute('role');
            searchField.closest('.select2-selection').removeAttribute('role');
          });
          // Do the same for the span composing the "currently selected" option
          // in the select2 dropdown, referencing the label field directly.
          document.querySelectorAll('.js-form-type-select').forEach((select_container) => {
            const label = select_container.querySelector('label');
            const select2_selection = select_container.querySelector('.select2-selection');
            if (label && select2_selection) {
              select2_selection.setAttribute('aria-labelledby', label.getAttribute("id"));
            }
          });
        }

        // Call the initialization function on the specified select elements.
        documentReady(function () {
          initializeSelect2('form.views-exposed-form select, form.webform-submission-form select');
          updateSelect2Accessibility();
        });

      });
    }
  };

})(jQuery, Drupal, once);
