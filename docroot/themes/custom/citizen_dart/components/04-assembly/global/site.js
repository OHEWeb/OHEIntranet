(function ($, Drupal, once) {

  /* BACK TO TOP
  ------------------ */
  Drupal.behaviors.backToTop = {
    attach: function (context, settings) {
      once('backTop', 'html.js', context).forEach(() => {
        window.addEventListener('scroll', function () {
          var back = window.innerHeight * 0.8;
          if (window.scrollY > back) {
            document.querySelector('.back-anchor').style.display = 'block';
          } else {
            document.querySelector('.back-anchor').style.display = 'none';
          }
        });
        document.querySelector('.back-anchor a').addEventListener('click', function (e) {
          e.preventDefault();
          window.scrollTo({
            top: document.body.offsetTop - 10,
            behavior: 'smooth'
          });
        });
      });
    }
  }
  Drupal.behaviors.widthCheck = {
    attach: function (context, settings) {
      once('desktopSizing', 'body', context).forEach(() => {
        // Get desktop width from CSS vars set in 00-base/variables/_units.scss.
        let deskWidth = window.getComputedStyle(document.documentElement).getPropertyValue('--desk-size');
        if (!deskWidth) {
          // As a backup, just in case the browser doesn't support CSS vars.
          deskWidth = "984px";
        }
        deskWidth = deskWidth.replace("px", "");
        let currentSize = "";
        const primary_menu = $('#block-citizen-dart-mainnavigation', context).find('ul.level-0');
        const secondary_menu = $('#block-secondary-menu > ul', context);
        widthCheck();

        window.addEventListener('resize', widthCheck);

        function widthCheck() {
          const oldSize = currentSize;
          if ($(window).width() >= deskWidth) {
            currentSize = "desk";
            if (oldSize !== currentSize) {
              // We've changed to desktop, so move the secondary menu items
              // back.
              primary_menu.find('.secondary-subnav').removeClass('tbm-submenu');
              primary_menu.find('li.secondary-addon').removeClass('tbm-item level-1').appendTo(secondary_menu);
            }
          }
          else {
            currentSize = "mobile";
            if (oldSize !== currentSize) {
              // We've changed to mobile, so move the secondary menu items into
              // the primary menu, and be sure it functions just like a TBMM
              // menu item.
              secondary_menu.find('.secondary-subnav').addClass('tbm-submenu');
              secondary_menu.children('li').addClass('tbm-item level-1 secondary-addon').appendTo(primary_menu).find('.tbm-secondary-toggle').on("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                e.target.parentElement.parentElement.classList.toggle('open');
              });
            }
          }
          if (oldSize !== currentSize) {
            $("body").removeClass("size-" + oldSize);
            $("body").addClass("size-" + currentSize);
          }
        }
      });
    }
  }

})(jQuery, Drupal, once);
