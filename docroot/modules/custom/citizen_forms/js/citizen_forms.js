/**
 * @file
 * Handles custom JavaScript for Citizen Forms.
 */

(function (Drupal, drupalSettings) {
  Drupal.behaviors.citizenForms = {
    attach: function (context, settings) {
      // Get the PDF download URL from Drupal settings.
      const pdfDownloadUrl = drupalSettings.citizenForms?.pdfDownloadUrl;

      if (pdfDownloadUrl) {
        // Add click event listener to the "Save and Print (PDF)" button.
        const printButton = context.querySelector('#edit-actions-submit') ||
          context.querySelector('#edit-submit');
        if (printButton) {
          printButton.addEventListener('click', function (event) {
            event.preventDefault(); // Prevent default form submission.

            // Trigger the download of the PDF.
            const link = document.createElement('a');
            link.href = pdfDownloadUrl;
            link.download = 'submission.pdf';
            link.click();

            console.log('PDF download triggered.');
          });
        }
      }

      // Update button labels
      const draftButton = document.querySelector('#edit-draft');
      const submitButton = document.querySelector('#edit-submit');

      if (draftButton) {
        draftButton.value = 'Save'; // Update the "Save Draft" button label
        console.log('Updated Save Draft button label to "Save".');
      }

      if (submitButton) {
        submitButton.value = 'Save and Print (PDF)'; // Update the "Submit" button label
        console.log('Updated Submit button label to "Save and Print (PDF)".');
      }
    },
  };
})(Drupal, drupalSettings);

(function (Drupal, drupalSettings) {
  Drupal.behaviors.citizenForms = {
    attach: function (context, settings) {
      const addStudentsButton = document.querySelector('#edit-draft');
      const studentFieldset = document.querySelector('.student-data');

      if (addStudentsButton && studentFieldset) {
        addStudentsButton.addEventListener('click', function (event) {
          if (addStudentsButton.value === 'Save and Add Students') {
            event.preventDefault(); // Prevent default form submission.
            studentFieldset.style.display = 'block'; // Show the student fieldset.
          }
        });
      }
    },
  };
})(Drupal, drupalSettings);

(function (Drupal) {
  Drupal.behaviors.citizenForms = {
    attach: function (context) {
      document.querySelector('.delete-student-row').forEach(function (button) {
        button.addEventListener('click', function () {
          const index = button.dataset.rowIndex;
          const studentDataJson = document.getElementById('student-data-json');
          const data = JSON.parse(studentDataJson.value);
          data.splice(index, 1);
          studentDataJson.value = JSON.stringify(data);
          Drupal.ajax({ url: window.location.href }).execute();
        });
      });
    },

    clearStudentDataForm: function () {
      document.querySelectorAll('#edit-student-data input').forEach((input) => {
        input.value = '';
      });
    },
  };
})(Drupal);
