(function (Drupal, once) {

  /* CONTENT PLACER PARAGRAPH SELECT LIST FUNCTIONALITY
  ----------------------- */
  Drupal.behaviors.contentPlacer = {
    attach: function (context) {
      once('isContentPlacer', '.field--name-field-content-type', context).forEach(contentTypeField => {
        // Hide select and limit fields that are not the content type (taxonomy)
        // field. These get displayed later depending on which content type is
        // selected.
        hideAllBut('.field--widget-options-select, .field--name-field-limit-list, .field--name-field-width', contentTypeField, context);
        const contentTypeSelect = contentTypeField.querySelector("select");
        let typeName = getTypeString(contentTypeSelect);

        // If the Content Placer has already had options set, make sure the
        // appropriate fields are shown.
        if (typeName && contentTypeSelect.selectedOptions[0].value != "_none") {
          // Store the "machine name" of the currently selected Content type.
          context.querySelectorAll('.field--name-field-' + typeName + '-list-type').forEach(taxonomyListType => {
            taxonomyListType.style.display = 'block';
            taxonomyListSelect = taxonomyListType.querySelector("select");
            if (taxonomyListSelect.selectedOptions[0].value == 'custom') {
              hideShowAdditionalField(context, typeName, true);
            }
          });
        }

        // Assign onchange events to various fields to hide and show related
        // fields.
        contentTypeField.addEventListener("change", event => {
          // Re-hide any fields that may have been unhidden since the last
          // change.
          hideAllBut('.field--widget-options-select, .field--name-field-limit-list, .field--name-field-width', contentTypeField, context, true);

          typeName = getTypeString(event.target);
          if (typeName && context.querySelector('.field--name-field-' + typeName + '-list-type')) {
            context.querySelector('.field--name-field-' + typeName + '-list-type').style.display = 'block';
          }
        });

        // Show or hide additional options when "Custom" is selected.
        context.querySelectorAll("div[class*='-list-type']").forEach((taxonomyListType) => {
          //when one of the list type fields selects are changed
          taxonomyListType.querySelector('select').addEventListener("change", event => {

            if (typeName) {
              // If the list type is custom, show the matching category field.
              if (getTypeString(event.target) == 'custom') {
                hideShowAdditionalField(context, typeName, true);
              }
              else {
                hideShowAdditionalField(context, typeName);
              }
            }
          });
        });
      });
      once('isLeadinSection', '.field--name-field-leadin-type', context).forEach(leadinTypeField => {
        // Hide paragraphs fields depending on which type of Leadin Type is
        // selected.
        const leadinTypeSelect = leadinTypeField.querySelector("select");
        let typeName = getTypeString(leadinTypeSelect, true);
        hideAllBut('.field--widget-paragraphs', leadinTypeField, context);

        // If the Leadin Section has already had a type set, make sure the
        // appropriate fields are shown.
        if (typeName && leadinTypeSelect.selectedIndex != "_none") {
          context.querySelectorAll('.field--name-field-leadin-' + typeName).forEach(paragraphsType => {
            paragraphsType.style.display = 'block';
          });
        }
        // Watch the field to show/hide Paragraphs fields based on selection.
        leadinTypeField.addEventListener("change", event => {
          typeName = getTypeString(event.target, true);
          // Re-hide any fields that may have been unhidden since the last
          // change.
          hideAllBut('.field--widget-paragraphs', leadinTypeField, context, true);

          if (typeName && leadinTypeSelect.selectedIndex != "_none") {
            context.querySelector('.field--name-field-leadin-' + typeName).style.display = 'block';
          }
        });
      });
    }
  };

  /* Add paragraph preview labels
  ----------------------- */
  Drupal.behaviors.previewLabel = {
    attach: function (context) {
      once('isParaPreview', '.lp-builder .paragraph--view-mode--preview', context).forEach((element) => {
        if (typeof element.dataset.type !== 'undefined') {
          const label = document.createElement('div');
          label.className = "para-preview-label";
          label.innerHTML = element.dataset.type.replace(/_/g, ' ') + " widget";
          element.prepend(label);
        }
      });
    }
  };

  /**
   * Generates a machine name based on the selected option in a select element.
   * @param {HTMLSelectElement} selectTarget
   * @param {boolean} byKey
   * @returns {string}
   */
  function getTypeString(selectTarget, byKey = false) {
    let returnString = null;
    if (selectTarget?.selectedOptions && selectTarget.selectedOptions[0]) {
      const option = byKey ? selectTarget.selectedOptions[0].value : selectTarget.selectedOptions[0].text;
      returnString = option.toLowerCase().replace(/_|\//g, '-');
    }
    return returnString;
  }

  /**
   * Hides or shows Category and Affiliation links for Views displays.
   * @param {HTMLSelectElement} context
   * @param {string} typeName
   * @param {boolean} show
   */
  function hideShowAdditionalField(context, typeName, show = false) {
    fields = [
      '.field--name-field-' + typeName + '-category',
      '.field--name-field-microsite',
      '.field--name-field-limit-list',
      '.field--name-field-width',
    ].join(', ');
    context.querySelectorAll(fields).forEach(element => {
      element.style.display = show ? 'block' : 'none';
    });
  }

  /**
   * Hides all Nodes meeting hideSelector within a context, except for keepNode.
   * @param {string} hideSelector: a jQuery-style selector of HTMLNodes to hide.
   * @param {HTMLElement} keepNode: a Node that should not be hidden.
   * @param {Document} context: a DOM Node that the query is restricted to.
   * @param {boolean} unset: set all select boxes to the "_none" option as well.
   **/
  function hideAllBut(hideSelector, keepNode, context, unset = false) {
    context.querySelectorAll(hideSelector).forEach(hideNode => {
      if (hideNode !== keepNode) {
        // Reset selected options to the default value, if unset is selected.
        if (unset) {
          const select = hideNode.querySelector("select");
          if (select) {
            select.selectedIndex = "_none";
          }
        }
        hideNode.style.display = 'none';
      }
    });
  }

})(Drupal, once);
