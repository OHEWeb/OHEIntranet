(function (Drupal, drupalSettings) {
  Drupal.behaviors.citizenLinkReferrer = {
    attach: function (context, settings) {
      // Get settings passed from Drupal and/or persisted in localStorage.
      var settingsRef = drupalSettings.citizen_link_referrer || {};
      var domains = settingsRef.domains || [];
      var params = {};
      // If the server provided params, use and persist them.
      if (settingsRef.params && Object.keys(settingsRef.params).length > 0) {
        params = settingsRef.params;
        try {
          localStorage.setItem('citizen_link_referrer_params', JSON.stringify(params));
        }
        catch (e) {
          // silent
        }
      }
      else {
        // Fallback to stored params in localStorage.
        try {
          var stored = localStorage.getItem('citizen_link_referrer_params');
          params = stored ? JSON.parse(stored) : {};
        }
        catch (e) {
          params = {};
        }
      }
      // Nothing to do if we have no params or no domains configured.
      if (Object.keys(params).length === 0 || domains.length === 0) {
        return;
      }
      // Find all anchor tags with href in the current context.
      var anchors = context.querySelectorAll('a[href]');
      anchors.forEach(function (anchor) {
        var href = anchor.getAttribute('href');
        // Only process absolute HTTP/S links.
        if (href.indexOf('http://') !== 0 && href.indexOf('https://') !== 0) {
          return;
        }
        var url;
        try {
          url = new URL(anchor.href);
        }
        catch (e) {
          return;
        }
        var host = url.hostname;
        var match = domains.some(function (domain) {
          return host === domain || host.endsWith('.' + domain);
        });
        if (!match) {
          return;
        }
        // Append each param if it's not already in the URL.
        Object.keys(params).forEach(function (key) {
          if (!url.searchParams.has(key)) {
            url.searchParams.set(key, params[key]);
          }
        });
        anchor.setAttribute('href', url.toString());
      });
    }
  };
})(Drupal, drupalSettings);