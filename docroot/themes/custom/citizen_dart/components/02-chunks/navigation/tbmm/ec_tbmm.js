(function ($, Drupal, once) {

  /* BACK TO TOP
  ------------------ */
  Drupal.behaviors.ec_tbmm = {
    attach: function (context, settings) {
      once('ec_tbmm_secondary', '.block-secondary-menu, .secondary-addon', context).forEach((secondary_menu) => {
        secondary_menu.querySelectorAll('.tbm-secondary-toggle').forEach((element) => {
          element.addEventListener("click", open_tbmm_element);
        });
        secondary_menu.querySelectorAll('.tbm-toggle').forEach((element) => {
          element.addEventListener('keydown', event => {
            if (event.keyCode === 13) {
              open_tbmm_element(event);
            }
          })
        })
      });
    }
  }

  function open_tbmm_element(e) {
    e.preventDefault();
    e.stopPropagation();
    e.target.parentElement.parentElement.classList.toggle('open');
  }

})(jQuery, Drupal, once);
