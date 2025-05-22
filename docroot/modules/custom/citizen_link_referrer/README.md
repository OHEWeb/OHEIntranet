 # Citizen Link Referrer

 ## Overview

 Citizen Link Referrer is a custom Drupal module that captures specified query parameters from incoming requests on configured paths or hosts, stores them in the user session (and optionally localStorage), and appends them to outbound links targeting designated domains. It supports both server-side link preprocessing and a client-side JavaScript fallback for dynamic or cached pages.

 ## Dependencies & Requirements

 - Drupal core ^11 (core_version_requirement)
 - Symfony HttpKernel and RequestStack components (used in EventSubscriber)
 - JavaScript libraries:
   - core/drupal
   - core/drupalSettings

 ## Installation

 1. Place the module in `modules/custom/citizen_link_referrer`.
 2. Enable the module:
    ```bash
    drush en citizen_link_referrer -y
    ```
 3. Run database updates:
    ```bash
    drush updatedb
    ```
 4. Configure settings at _Administration → Configuration → System → Citizen Link Referrer_.

 ## Features

 - **Capture query parameters**
   Listens to incoming requests on configured path prefixes or hosts, filters parameters by a whitelist, and stores allowed parameters in the user session.
   (see `src/EventSubscriber/ReferrerSubscriber.php`)

 - **Server-side link rewriting**
   Implements `hook_preprocess_link()` to append stored query parameters to external links pointing to configured target domains before rendering.
   (see `citizen_link_referrer.module`)

 - **Client-side link rewriting**
   Attaches a JavaScript behavior that reads parameters from session or localStorage and appends them to outbound links on the page at runtime.
   (see `js/link_referrer.js` and `citizen_link_referrer.libraries.yml`)

 - **Configurable via Admin UI**
   Provides a settings form for path prefix, parameter whitelist, target domains, and capture hosts.
   (see `src/Form/SettingsForm.php`)

 ## File Structures

 ```
 citizen_link_referrer/
 ├── config/
 │   ├── install/citizen_link_referrer.settings.yml
 │   └── schema/citizen_link_referrer.schema.yml
 ├── js/
 │   └── link_referrer.js
 ├── src/
 │   ├── EventSubscriber/ReferrerSubscriber.php
 │   └── Form/SettingsForm.php
 ├── citizen_link_referrer.info.yml
 ├── citizen_link_referrer.libraries.yml
 ├── citizen_link_referrer.module
 ├── citizen_link_referrer.routing.yml
 ├── citizen_link_referrer.services.yml
 └── citizen_link_referrer.links.menu.yml
 ```
