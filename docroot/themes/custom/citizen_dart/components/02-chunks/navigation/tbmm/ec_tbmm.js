(function ($, Drupal, once) {

  /* BACK TO TOP
  ------------------ */
  Drupal.behaviors.ec_tbmm = {
    attach: function (context, settings) {
      once('ec_tbmm', '.tbm', context).forEach(() => {
        document.querySelectorAll('a.tbm-link.level-1.tbm-toggle').forEach((element) => {
          element.addEventListener('click', function (e) {
            if (document.body.classList.contains('size-desk')) {
              e.preventDefault();
              e.target.parentElement.querySelector(':scope > .tbm-submenu-toggle').click();
            }
          });
        })
      });
    }
  }

})(jQuery, Drupal, once);
