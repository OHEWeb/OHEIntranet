/**
 * @file
 * Handles custom JavaScript for Citizen Forms.
 */

(function (Drupal, drupalSettings, jQuery) {

  function parseAmountToCents(input) {
    const s = String(input ?? '').replace(/[^0-9.\-]/g, '').trim();
    if (s === '' || s === '-' || s === '.' || s === '-.') return 0;
    const neg = s.startsWith('-') ? -1 : 1;
    const [wholeRaw, fracRaw = ''] = s.replace(/^\-/, '').split('.');
    const whole = parseInt(wholeRaw || '0', 10);
    const frac = parseInt((fracRaw + '00').slice(0, 2), 10);
    return neg * (whole * 100 + frac);
  }

  Drupal.behaviors.citizenForms = {
    attach: function (context, settings) {
      // Clear and hide or show the student data form fields on page load.
      const studentFieldset = document.querySelector('.student-data');
      const saveAndAddClicked = document.querySelector('[name="save_and_add_students_clicked"]');

      if (studentFieldset && saveAndAddClicked) {
        // Clear the student data fields
        Drupal.behaviors.citizenForms.clearStudentDataForm();
        if (saveAndAddClicked.value === '1') {
          // Show the student data fields.
          studentFieldset.classList.add('student-data-visible');
          studentFieldset.classList.remove('student-data-hidden');
        } else {
          // Hide the student data fields.
          studentFieldset.classList.add('student-data-hidden');
          studentFieldset.classList.remove('student-data-visible');
        }
      }

      // Handle PDF download.
      const pdfDownloadUrl = drupalSettings.citizenForms?.pdfDownloadUrl;
      if (pdfDownloadUrl) {
        const printButton = context.querySelector('#edit-actions-submit') ||
          context.querySelector('#edit-submit');
        if (printButton) {
          const saveAndPrintInput = document.querySelector('#save-and-print-action');
          if (saveAndPrintInput.value === '1') {
            saveAndPrintInput.value = '';
            const link = document.createElement('a');
            link.href = pdfDownloadUrl;
            link.download = 'submission.pdf';
            link.click();
            console.log('PDF download triggered.');
          }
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
      const studentDataJson = document.getElementById('student-data-json');
      if (addStudentsButton && studentFieldset && studentDataJson) {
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
        button.addEventListener('click', function (event) {
          event.preventDefault();
          const amountMismatchInput = document.getElementById('amount-mismatch-action');
          if (amountMismatchInput) {
            amountMismatchInput.value = '';
          }

          const amountMismatchError = document.querySelector('.drupal-message.error-message');
          if (amountMismatchError) {
            amountMismatchError.style.display = 'none';
          }
          const index = button.getAttribute('data-row-index') - 1;
          const studentDataJson = document.getElementById('student-data-json');
          const data = JSON.parse(studentDataJson.value);

          if (data && data[index]) {
            const studentData = data[index];
            // Populate input fields with the selected row's data.
            document.querySelector('#student-data-wrapper input[name="student_name"]').value = studentData.student_name;
            document.querySelector('#student-data-wrapper input[name="mnaid_id_or_ssn"]').value = studentData.mnaid_id_or_ssn;
            document.querySelector('#student-data-wrapper input[name="student_amount"]').value = studentData.student_amount;
            jQuery('#student-data-wrapper select[name="term"]').val(studentData.term).trigger('change');
            jQuery('#student-data-wrapper select[name="reason"]').val(studentData.reason).trigger('change');
            jQuery('#student-data-wrapper select[name="disbursement_enrollment_level"]').val(studentData.disbursement_enrollment_level).trigger('change');
            jQuery('#student-data-wrapper select[name="current_enrollment_level"]').val(studentData.current_enrollment_level).trigger('change');

            // Ensure the student data fieldset is visible.
            const studentFieldset = document.querySelector('.student-data');
            if (studentFieldset) {
              // Show the student data fieldset.
              studentFieldset.classList.remove('student-data-hidden');
              studentFieldset.classList.add('student-data-visible');

              // Scroll to the student data fieldset.
              studentFieldset.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            // Set the hidden input field to track the editing row index.
            const editingRowIndexField = document.querySelector('#editing-row-index');
            if (editingRowIndexField) {
              editingRowIndexField.value = index;
            } else {
              console.error('The hidden input field for editing-row-index is missing.');
            }
          }
        });
      });

      // Handle delete student row functionality.
      document.querySelectorAll('.delete-student-row').forEach(function (button) {
        button.addEventListener('click', function () {
          event.preventDefault();
          const index = button.dataset.rowIndex - 1;
          const deleteInput = document.querySelector('#deleting-row-index');
          if (deleteInput) {
            let amountMismatchInput = document.getElementById('amount-mismatch-action');
            if (amountMismatchInput) {
              amountMismatchInput.value = '';
            }
            deleteInput.value = index; // Set the hidden field value.
            document.querySelector('form').submit(); // Trigger form submission.
          }
        });
      });

      // Handle "Cancel" button for the student data form.
      const cancelButton = document.querySelector('.student-data-cancel');
      if (cancelButton) {
        cancelButton.addEventListener('click', function (event) {
          event.preventDefault(); // Prevent default behavior.
          Drupal.behaviors.citizenForms.clearStudentDataForm();
          // Unset the hidden input field to clear the editing row index.
          const editingRowIndexField = document.querySelector('#editing-row-index');
          if (editingRowIndexField) {
            editingRowIndexField.value = '';
          } else {
            console.error('The hidden input field for editing-row-index is missing.');
          }
          if (studentFieldset) {
            studentFieldset.classList.add('student-data-hidden');
            studentFieldset.classList.remove('student-data-visible');
          }
          console.log('Student data form cleared and hidden.');
        });
      }

      // Handle the "Add Student" button.
      const addStudentButton = document.querySelector('.add-student-button');

      if (addStudentButton && studentFieldset) {
        addStudentButton.addEventListener('click', function (event) {
          event.preventDefault();
          const amountMismatchInput = document.getElementById('amount-mismatch-action');
          if (amountMismatchInput) {
            amountMismatchInput.value = '';
          }

          const amountMismatchError = document.querySelector('.drupal-message.error-message');
          if (amountMismatchError) {
            amountMismatchError.style.display = 'none';
          }

          // Clear the student data input fields.
          Drupal.behaviors.citizenForms.clearStudentDataForm();

          // Show the student data fieldset.
          studentFieldset.classList.remove('student-data-hidden');
          studentFieldset.classList.add('student-data-visible');

          // Scroll to the student data fieldset.
          studentFieldset.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
      }

      // Main buttons validation.
      document.querySelectorAll('.save-button, .save-and-print-button').forEach((button) => {
        button.addEventListener('click', function (event) {
          const requiredFields = document.querySelectorAll('.main-fields');
          let isValid = true;

          requiredFields.forEach((field) => {
            if (!field.value.trim()) {
              isValid = false;

              // Add an error class or display a validation message.
              field.classList.add('error');
              let errorMessage = field.nextElementSibling; // Use nextElementSibling to ensure it targets an element.
              if (!errorMessage || !errorMessage.classList.contains('error-message')) {
                errorMessage = document.createElement('div');
                errorMessage.className = 'error-message';
                errorMessage.innerText = 'Please fill out this field.';
                field.parentNode.insertBefore(errorMessage, field.nextSibling);
              }
            } else {
              field.classList.remove('error');
              const errorMessage = field.nextElementSibling; // Use nextElementSibling to locate the error message.
              if (errorMessage && errorMessage.classList.contains('error-message')) {
                errorMessage.remove();
              }
            }
          });

          if (!isValid) {
            event.preventDefault();
          } else {
            // Check if the clicked button is the "Save and Print (PDF)" button.
            if (event.target.classList.contains('save-and-print-button')) {
              const saveAndPrintInput = document.querySelector('#save-and-print-action');
              if (saveAndPrintInput) {

                // Perform additional validation for the Student Refund form.
                const studentDataJson = document.getElementById('student-data-json');
                const mainAmountField = document.querySelector('#edit-amount'); // Adjust ID if needed.

                if (studentDataJson && mainAmountField) {
                  const studentData = JSON.parse(studentDataJson.value || '[]');
                  const totalCents = studentData.reduce(
                    (sum, s) => sum + parseAmountToCents(s.student_amount),
                    0
                  );
                  const mainCents = parseAmountToCents(mainAmountField.value || 0);
                  const amountMismatchInput = document.getElementById('amount-mismatch-action');

                  if (studentData.length === 0 || totalCents !== mainCents) {
                    saveAndPrintInput.value = '';
                    if (amountMismatchInput) amountMismatchInput.value = '1';
                  } else {
                    if (amountMismatchInput) amountMismatchInput.value = '';
                    saveAndPrintInput.value = '1';
                  }
                } else {
                  saveAndPrintInput.value = '1'; // Mark the print action.
                }
              }
            } else {
              let amountMismatchInput = document.getElementById('amount-mismatch-action');
              if (amountMismatchInput) {
                amountMismatchInput.value = '';
              }
            }
          }
        });
      });

      // Student data section validation.
      const studentDataSubmit = document.querySelector('.student-data-submit');
      if (studentDataSubmit) {
        studentDataSubmit.addEventListener('click', function (event) {
          const studentFieldset = document.querySelector('.student-data');
          if (studentFieldset && studentFieldset.classList.contains('student-data-visible')) {
            const requiredFields = document.querySelectorAll('#student-data-wrapper input, #student-data-wrapper select');
            let isValid = true; // Initialize validation flag.

            // Loop through each required field and validate.
            requiredFields.forEach((field) => {
              if (!field.value.trim()) {
                isValid = false; // Mark as invalid if the field is empty.

                // Add error class and validation message.
                field.classList.add('error');
                let errorMessage = field.nextElementSibling; // Use nextElementSibling for safety.
                if (!errorMessage || !errorMessage.classList.contains('error-message')) {
                  errorMessage = document.createElement('div');
                  errorMessage.className = 'error-message';
                  errorMessage.innerText = 'Please fill out this field.';
                  field.parentNode.insertBefore(errorMessage, field.nextSibling);
                }
              } else {
                // Remove error class and validation message if valid.
                field.classList.remove('error');
                const errorMessage = field.nextElementSibling; // Use nextElementSibling to locate the error message.
                if (errorMessage && errorMessage.classList.contains('error-message')) {
                  errorMessage.remove();
                }
              }
            });

            // Prevent form submission if validation fails.
            if (!isValid) {
              event.preventDefault();
            }
          }
        });
      }
    },

    // Clear student data form fields.
    clearStudentDataForm: function () {
      document.querySelectorAll('#student-data-wrapper input').forEach((input) => {
        input.value = '';
      });
      document.querySelectorAll('#student-data-wrapper select').forEach((select) => {
        if (jQuery(select).data('select2')) {
          // Use jQuery for Select2 elements.
          jQuery(select).val('').trigger('change');
        } else {
          // Use vanilla JS for standard selects.
          select.value = '';
        }
      });

      // Reset button labels.
      const submitButton = document.querySelector('.student-data-submit');
      const cancelButton = document.querySelector('.student-data-cancel');

      if (submitButton) {
        submitButton.value = 'Submit'; // Ensure the "Submit" label is restored.
      }

      if (cancelButton) {
        cancelButton.value = 'Cancel'; // Ensure the "Cancel" label is restored.
      }
    },
  };
})(Drupal, drupalSettings, jQuery);
