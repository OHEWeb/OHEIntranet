/**
 * @file
 * Handles custom JavaScript for Citizen Forms.
 */

(function (Drupal, drupalSettings) {
  Drupal.behaviors.citizenForms = {
    attach: function (context, settings) {
      // Handle PDF download.
      const pdfDownloadUrl = drupalSettings.citizenForms?.pdfDownloadUrl;
      if (pdfDownloadUrl) {
        const printButton = context.querySelector('#edit-actions-submit') ||
          context.querySelector('#edit-submit');
        if (printButton) {
          printButton.addEventListener('click', function (event) {
            event.preventDefault();
            const link = document.createElement('a');
            link.href = pdfDownloadUrl;
            link.download = 'submission.pdf';
            link.click();
            console.log('PDF download triggered.');
          });
        }
      }

      // Update button labels.
      const draftButton = document.querySelector('#edit-draft');
      const submitButton = document.querySelector('#edit-submit');
      if (draftButton) {
        draftButton.value = 'Save';
      }
      if (submitButton) {
        submitButton.value = 'Save and Print (PDF)';
      }

      // Handle "Save and Add Students" button.
      const addStudentsButton = document.querySelector('.student-refund-submit');
      const studentFieldset = document.querySelector('.student-data');
      if (addStudentsButton && studentFieldset) {
        addStudentsButton.addEventListener('click', function (event) {
          if (addStudentsButton.classList.contains('save-add-students')) {
            event.preventDefault();
            studentFieldset.style.display = 'block';
          }
        });
      }

      // Handle delete student row functionality.
      document.querySelectorAll('.delete-student-row').forEach(function (button) {
        button.addEventListener('click', function () {
          const index = button.dataset.rowIndex;
          const studentDataJson = document.getElementById('student-data-json');
          const data = JSON.parse(studentDataJson.value);
          data.splice(index, 1);
          studentDataJson.value = JSON.stringify(data);
          Drupal.ajax({ url: window.location.href }).execute();
        });
      });

      // Handle visibility of student data fieldset on load.
      if (studentFieldset) {
        const isVisible = drupalSettings.citizenForms?.showStudentData || false;
        studentFieldset.style.display = isVisible ? 'block' : 'none';
      }

      // Handle "Cancel" button for the student data form.
      const cancelButton = document.querySelector('.student-data-cancel');
      if (cancelButton) {
        cancelButton.addEventListener('click', function (event) {
          event.preventDefault(); // Prevent default behavior.
          Drupal.behaviors.citizenForms.clearStudentDataForm();
          if (studentFieldset) {
            studentFieldset.style.display = 'none'; // Hide the fieldset.
          }
          console.log('Student data form cleared and hidden.');
        });
      }
    },

    // Clear student data form fields.
    clearStudentDataForm: function () {
      document.querySelectorAll('#edit-student-data input').forEach((input) => {
        input.value = '';
      });
      document.querySelectorAll('#edit-student-data select').forEach((select) => {
        select.value = ''; // Reset dropdowns.
      });
    },
  };
})(Drupal, drupalSettings);
