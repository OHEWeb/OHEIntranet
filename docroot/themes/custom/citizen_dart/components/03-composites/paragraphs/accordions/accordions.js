(function (Drupal, once) {

  Drupal.behaviors.accordion = {
    attach: function (context, settings) {
      once('accordion', '.field-accordion-items', context).forEach(accordions => {
        let anchor = null;
        if (window.location.hash) {
          // If the URL of a page has a "hash", we might be linking directly to
          // an accordion.
          anchor = window.location.hash.slice(1);
        }
        accordions.querySelectorAll('.accordion-item').forEach(function (accordion) {
          const header = accordion.querySelector('.accordion-header');
          if (anchor !== null && accordion.getAttribute('id') === anchor) {
            // If we were linked to this accordion, make sure it is open and
            // that the browser scrolls to it (in case things shifted around
            // after loading).
            toggleAccordion(accordion, true);
            accordion.scrollTo();
          }
          header.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            // Expand/Collapse clicked accordion.
            if (accordion.classList.contains('collapsed')) {
              toggleAccordion(accordion, true);
            }
            else {
              toggleAccordion(accordion, false);
            }
          });
        });
      });
      // [ COLLAPSE ]
      once("expand-all-accordions", ".paragraph--type--accordions .widget-wrapper", context).forEach(accordion_container => {
        const widget_wrapper = accordion_container.querySelector(".field-accordion-items");
        const expand_text = document.createTextNode(Drupal.t("Expand All"));
        const collapse_text = document.createTextNode( Drupal.t("Collapse All"));
        const children = accordion_container.querySelectorAll('.accordion-item');

        // First disable any links that appear within the children's content.
        children.forEach(accordion => {
          toggleDisableLinks(accordion);
        })

        if (children.length > 1) {
          // Create the "Expand/Collapse All" link.
          const expand_all = document.createElement("a");
          expand_all.classList.add("accordion-expand-all");
          expand_all.setAttribute('href', '#');
          expand_all.appendChild(expand_text);
          expand_all.addEventListener("click", function (e) {
            // On click, go through all accordions and ensure they match the
            // new state of the expander.
            e.preventDefault();
            e.stopPropagation();

            const is_open = e.target.classList.contains('open');
            if (is_open) {
              e.target.classList.remove('open');
              collapse_text.remove();
              expand_all.appendChild(expand_text);
              children.forEach(accordion => {
                toggleAccordion(accordion, false);
              });
            }
            else {
              e.target.classList.add('open');
              expand_text.remove();
              expand_all.appendChild(collapse_text);
              children.forEach(accordion => {
                toggleAccordion(accordion, true);
              });
            }
          });
          accordion_container.insertBefore(expand_all, widget_wrapper);
        }
      });

      function toggleDisableLinks(accordion, state = true) {
        accordion.querySelectorAll(".accordion-content a").forEach(element => {
          element.setAttribute('disabled', state);
          element.setAttribute('aria-disabled', state);
          element.setAttribute('tabIndex', state ? -1 : 0);
        });
      }

      /**
       * Opens or closes an accordion to match the state passed in "open".
       *
       * @param {Node} accordion
       * @param {boolean} open
       *  Whether or not to open this accordion. TRUE = "expand".
       *  If the accordion already matches this state, nothing happens.
       */
      function toggleAccordion(accordion, open = true) {
        const header = accordion.querySelector('.accordion-header');
        const content = accordion.querySelector('.accordion-content');
        if (open && accordion.classList.contains('collapsed')) {
          accordion.classList.remove('collapsed');
          accordion.classList.add('expanded');
          toggleDisableLinks(accordion, false);

          header.setAttribute('aria-expanded', 'true');
          content.setAttribute('aria-hidden', 'false');

          // Set max-height to 0 initially, then to scrollHeight after a
          // tiny delay to trigger the transition.
          content.style.maxHeight = '0px';
          setTimeout(() => {
            content.style.maxHeight = content.scrollHeight + 'px';
          }, 10);
        }
        if (!open && accordion.classList.contains('expanded')) {
          accordion.classList.remove('expanded');
          accordion.classList.add('collapsed');
          toggleDisableLinks(accordion, true);

          header.setAttribute('aria-expanded', 'false');
          // Ensure smooth transition by setting initial max-height, if
          // expanded, on load.
          content.style.maxHeight = content.scrollHeight + 'px';
          content.setAttribute('aria-hidden', 'true');

          setTimeout(() => {
            content.style.maxHeight = '0px'; // Collapse to 0px
          }, 10);
        }
      }
    }
  }

})(Drupal, once);
