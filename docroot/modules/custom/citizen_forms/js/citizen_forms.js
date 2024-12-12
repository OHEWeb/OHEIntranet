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
        const printButton = document.querySelector('#edit-actions-submit');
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
    },
  };
})(Drupal, drupalSettings);
