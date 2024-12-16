/**
 * @file
 * Handles custom JavaScript for Citizen Forms.
 */

(function (Drupal, drupalSettings, jQuery) {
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
      const studentDataJson = document.getElementById('student-data-json');
      if (addStudentsButton && studentFieldset && studentDataJson) {
        addStudentsButton.addEventListener('click', function (event) {
          if (addStudentsButton.classList.contains('save-add-students')) {
            event.preventDefault();
            // Optional: Check for valid JSON data (if needed).
            try {
              const studentData = JSON.parse(studentDataJson.value || '[]');
              console.log('Current student data:', studentData); // Debugging info.
            } catch (e) {
              console.error('Invalid student data JSON:', e);
            }

            studentFieldset.style.display = 'block';
          }
        });

        // Toggle label based on student rows.
        const studentData = JSON.parse(studentDataJson.value || '[]');
        if (studentData.length > 0) {
          addStudentsButton.classList.remove('save-add-students');
          addStudentsButton.value = 'Save';
        } else {
          addStudentsButton.classList.add('save-add-students');
          addStudentsButton.value = 'Save and Add Students';
        }
      }

      // Handle "Edit" button functionality.
      document.querySelectorAll('.edit-student-row').forEach(function (button) {
        button.addEventListener('click', function () {
          const index = button.getAttribute('data-row-index');
          const studentDataJson = document.getElementById('student-data-json');
          const data = JSON.parse(studentDataJson.value);

          if (data && data[index]) {
            const studentData = data[index];
            // Populate input fields with the selected row's data.
            document.querySelector('#edit-student-data input[name="student_name"]').value = studentData.student_name;
            document.querySelector('#edit-student-data input[name="mnaid_id_or_ssn"]').value = studentData.mnaid_id_or_ssn;
            document.querySelector('#edit-student-data input[name="student_amount"]').value = studentData.student_amount;
            document.querySelector('#edit-student-data select[name="term"]').value = studentData.term;
            document.querySelector('#edit-student-data select[name="reason"]').value = studentData.reason;
            document.querySelector('#edit-student-data select[name="disbursement_enrollment_level"]').value = studentData.disbursement_enrollment_level;
            document.querySelector('#edit-student-data select[name="current_enrollment_level"]').value = studentData.current_enrollment_level;

            // Ensure the student data fieldset is visible.
            const studentFieldset = document.querySelector('.student-data');
            if (studentFieldset) {
              studentFieldset.style.display = 'block';
            }
          }
        });
      });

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

        // If the select element is enhanced by Select2, update it.
        if (jQuery(select).data('select2')) {
          jQuery(select).val('').trigger('change'); // Reset and notify Select2.
        }

        // Reset button labels.
        const submitButton = document.querySelector('.student-data-submit');
        const cancelButton = document.querySelector('.student-data-cancel');

        if (submitButton) {
          submitButton.value = 'Submit'; // Ensure the "Submit" label is restored.
        }

        if (cancelButton) {
          cancelButton.value = 'Cancel'; // Ensure the "Cancel" label is restored.
        }

      });
    },
  };
})(Drupal, drupalSettings, jQuery);
