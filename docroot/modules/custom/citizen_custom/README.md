 # Citizen Custom

 ## Overview
 The Citizen Custom module is a Drupal 10/11 custom "glue" module for Electric Citizen sites. It provides a collection of enhancements, including:
 - Dynamic alerts via an AJAX-powered block
 - A configurable site search block and form integration
 - A social share block for nodes
 - Paragraph type enhancements for the Content Placer
 - Twig utility filters
 - Various theme hook implementations and preprocess functions
 - Admin interface tweaks via custom libraries
 - Form and UI alterations (layout builder, node forms)

 ## Dependencies & Requirements
 - Drupal core: ^10 || ^11
 - Module dependencies (declared in citizen_custom.info.yml):
   - js_cookie (package: `drupal/js_cookie`)
 - PHP 8.0+ (Drupal 10/11 requirement)

 Composer dependencies (composer.json):
 ```json
 {
   "type": "drupal-module",
   "license": "GPL-2.0+",
   "require": {}
 }
 ```
 Note: You may need to add `"drupal/js_cookie": "^1.0"` to `composer.json` if not already present.

 ## Installation
 1. Place the `citizen_custom` folder in `modules/custom/`.
 2. Run `composer require drupal/js_cookie` (if not already installed).
 3. Enable the module:
    ```bash
    drush en citizen_custom -y
    ```
 4. Clear caches:
    ```bash
    drush cr
    ```

 ## Features
 1. **Alerts Block (AJAX)**
    - `src/Plugin/Block/AlertsBlock.php` provides an empty placeholder `<div>` block.
    - `js/alerts-ajax.js` fetches `/ajax/alerts` via `src/Controller/Alerts::ajax()`.
    - Renders active alert nodes (`field_date` range) in `templates/alerts-ajax.html.twig`.
    - Uses `js_cookie` to allow users to dismiss alerts (30-day cookie).

 2. **Site Search Block & Form**
    - `src/Plugin/Block/SiteSearch.php` renders a site search form via `FormBuilder`.
    - `src/Form/SiteSearchForm.php` builds a GET search form, dynamically setting the action to the Views results route or a fallback path.
    - `hook_form_site_search_form_alter()` removes form tokens/IDs for cleaner GET parameters.

 3. **Social Share Block**
    - `src/Plugin/Block/SocialShare.php` injects the current node URL/title into a `social_share_block` theme.
    - Intended to render via a Twig template (missing).

 4. **Content Placer Paragraph Enhancements**
    - `js/admin.js` (`Drupal.behaviors.contentPlacer`) toggles paragraph configuration fields in the Layout Paragraphs UI.
    - Preprocess and Views hooks (`citizen_custom_views_pre_view()`) to adjust filters/pager for "Content Placer" paragraph views.

 5. **Twig Utility Filters**
    - `src/TwigExtension.php` defines a `shuffle` filter to randomize array elements in Twig templates.

 6. **Theme Hooks & Preprocess**
    - `citizen_custom_theme()` declares theme hooks: `citizen_custom`, `site_search`, `social_share_block`, `alerts_ajax`.
    - Preprocess functions in `citizen_custom.module`:
      - `hook_preprocess_html()` adds `role-{role}` classes to `<body>`.
      - `hook_preprocess_block()` adds ARIA `role="search"` to the site search block.

 7. **Caching and Block Alterations**
    - `hook_block_view_system_branding_block_alter()` & `hook_block_view_menu_block_alter()` disable caching on the Branding and Secondary Menu blocks for dynamic links/logos.

 8. **Admin UI Tweaks**
    - `citizen_custom_page_attachments()` attaches `admin-global` library (`css/admin.css`, `js/admin.js`) to admin routes.
    - `hook_form_alter()` hides unneeded revision/layout builder fields.
    - `hook_node_form_alter()` renames "Promote" checkboxes for News/Events content types.
    - `hook_local_tasks_alter()` hides Redirect settings tabs for non-administrators.

 ## File Structure
 ```text
 citizen_custom.info.yml
 citizen_custom.module
 citizen_custom.libraries.yml
 citizen_custom.routing.yml
 citizen_custom.permissions.yml
 citizen_custom.services.yml
 composer.json
 css/
   └─ admin.css
 icons/
   └─ paragraphs/*.svg
 js/
   ├─ admin.js
   └─ alerts-ajax.js
 src/
   Controller/
     └─ Alerts.php
   Form/
     └─ SiteSearchForm.php
   Plugin/
     Block/
       ├─ AlertsBlock.php
       ├─ SiteSearch.php
       └─ SocialShare.php
   TwigExtension.php
   Tests/
     └─ LoadTest.php
 templates/
   ├─ alerts-ajax.html.twig
   ├─ citizen_custom.html.twig
   └─ paragraph--citizen-custom.html.twig
 ```
