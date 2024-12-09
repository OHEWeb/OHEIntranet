(function (Drupal, once) {

  Drupal.behaviors.alertsAjax = {
    attach: function (context) {
      once('alertsAjax', '.block-alerts', context).forEach((container) => {
        // Send request to our Alert controller.
        // @see citizen_custom/src/Controller/Alerts.php.
        fetch('/ajax/alerts')
        .then(response => response.text())
        .then(html => {
          container.innerHTML = html;
        });
      });
    }
  }
} (Drupal, once));
