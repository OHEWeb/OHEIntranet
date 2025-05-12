(function(Drupal, once) {

  // move gtranslate block
  Drupal.behaviors.gtranslateBlock = {
    attach: function(context, settings) {
      once('gtranslate', '.gtranslate-subnav').forEach(translateContainer => {
        // Use JS to fill the translateToggle switch with the current language's
        // value, and put the links into a list.
        // Unfortunately the GTranslate module doesn't offer a better way to get
        // the active language or alter the render of the content.
        const translateToggle = translateContainer.querySelector('.gtranslate-toggle');
        const translateLabel = translateToggle.querySelector('.label--desk');
        const translateContent = translateContainer.querySelector('.gtranslate_wrapper');
        let translatePicked = translateContainer.querySelector('.gt-current-lang');
        translateLabel.textContent = translatePicked.textContent;

        // If the user clicks anywhere in the translate menu, update the toggle.
        // They may not be clicking a language, in which case: no harm done.
        translateContent.addEventListener("click", () => {
          // const translateToggle = translateContainer.querySelector('.gtranslate-toggle');
          // const translateLabel = translateToggle.querySelector('.label--desk');
          let translatePicked = translateContainer.querySelector('.gt-current-lang');
          translateLabel.textContent = translatePicked.textContent;
        });

        // Make sure keyboard users (or particularly voracious clickers) can
        // open/close the menu.
        translateToggle.addEventListener("click", event => {
          event.stopPropagation();
          event.preventDefault();
          translateContainer.classList.toggle("open");
        });
      })
    },
  }

}(Drupal, once));
