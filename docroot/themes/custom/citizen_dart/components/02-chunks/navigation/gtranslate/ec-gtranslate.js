(function(Drupal, once) {

  // move gtranslate block
  Drupal.behaviors.gtranslateBlock = {
    attach: function(context, settings) {
      once('gtranslate', '.gtranslate-container').forEach(translateContainer => {
        // Use JS to fill the translateToggle switch with the current language's
        // value.
        // Unfortunately the GTranslate module doesn't offer a better way to get
        // the active language.
        const translateToggle = translateContainer.querySelector('.gtranslate-toggle');
        const translateContent = translateContainer.querySelector('.gtranslate-content');
        let translatePicked = translateContainer.querySelector('.gt-current-lang');
        translateToggle.textContent = translatePicked.textContent;

        // If the user clicks anywhere in the translate menu, update the toggle.
        // They may not be clicking a language, in which case: no harm done.
        translateContent.addEventListener("click", () => {
          let translatePicked = translateContainer.querySelector('.gt-current-lang');
          translateToggle.textContent = translatePicked.textContent;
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
