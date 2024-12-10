(function (Drupal, once, cookies) {

  Drupal.behaviors.alertsAjax = {
    attach: function (context) {
      once('alertsAjax', '.block-alerts', context).forEach((container) => {
        // Send request to our Alert controller.
        // @see citizen_custom/src/Controller/Alerts.php.
        fetch('/ajax/alerts')
        .then(response => response.text())
        .then(html => {
          container.innerHTML = html;
          once('alertsHide', '.alert-container', context).forEach((alert) => {
            // Every alert has its nid stored in a data attribute.
            // @see citizen_custom/templates/alerts-ajax.html.twig.
            const name = 'ohe-alerts-hide-' + alert.dataset.alertId;
            // Onload, hide the alert if the cookie is set for this alert.
            if (cookies.get(name) === 'TRUE') {
              alert.classList.add("hidden");
            }
            alert.querySelector('.alerts-close').addEventListener('click', () => {
              alert.classList.add("hide");
              // The user closed this alert, so set the cookie and expire in 30
              // days.
              cookies.set(name, 'TRUE', { expires: 30});
            });

          });
        });
      });
    }
  }
} (Drupal, once, window.Cookies));
