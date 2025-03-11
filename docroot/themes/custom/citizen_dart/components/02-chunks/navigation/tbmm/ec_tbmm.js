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
      once('ec_tbmm_secondary', '.block-secondary-menu', context).forEach((secondary_menu) => {

        secondary_menu.querySelectorAll('.tbm-secondary-toggle').forEach((element) => {
          element.addEventListener("click", open_tbmm_element);
        });
        secondary_menu.querySelectorAll('.tbm-toggle').forEach((element) => {
          element.addEventListener('keydown', event => {
            if (event.keyCode === 13) {
              console.log('Enter!');
              open_tbmm_element(event);
            }
          })
        })
      })
    }
  }

  function open_tbmm_element(e) {
    e.preventDefault();
    e.stopPropagation();
    e.target.parentElement.parentElement.classList.toggle('open');
  }

})(jQuery, Drupal, once);
