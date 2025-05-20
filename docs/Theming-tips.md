# Theming Tips & Best Practices

This guide outlines the Electric Citizens best practices regarding Drupal theming in Twig, Javascript and Sass.

It includes tips on:

* Sass
* Twig
* Javascript
* Preprocess & Theme Suggestions
* Accessiblity
* Performance
* Admin Theming

## Cardinal Rule

Consistency is key. Pretty much everything you'll need to theme on the site has an existing theming example you can reference.  

## Sass (CSS)
* ALWAYS write all theming on the front-end in .scss (SASS) files. Never alter any of the .css files as these will be overwritten the next time the theme is compiled.
* This site uses Dart Sass to compile the theme. The instructions for installing Dart, compiling the theme, an overview of the theme structure and instructions for adding a new theme file are found in the THEME-INSTALL.md doc in the theme root.
* WHen writing Sass, do not repeat yourself. If you need to write the same theming lines more than a few times, create a mixin for them. That way you can just update that mixin in the future and not have to remember all the places you wrote those lines to update them individually.
* When writing Sass, always check if there is a variable or mixin that already exists that you should be using. Nearly all variables and mixins are found in /components/00-Base.
* Colors and fonts should always be added as resuable variables—never as hex codes or font-familys in the Sass code itself. Using variables makes the site more future proof in case changes are needed. 
* Sizing and spacing variables can also be very helpful.
* When adding a new Sass file, always place it in the correct atomic folder position. For example, a theming file for a new content type would go in /components/03-composites/nodes.
* When adding a new Sass file you have to add it to the forwards in the _index file in the root folder for that section of the theme. For example, a new content type type theming file would need to have @forward 'content_type_name/content_type_name'; in the _nodes_index.scss file in order for it to be found when Dart compiles the theme. The first part of the forward is the folder the file is in and the second part is the file name without the .scss suffix.
* When forwarding files, in some cases you will see a _critical.scss and an _index.scss. It is up to you to decide where you will forward your new file. Most new theming should go in _index.files which are compiled into the main styles.css file called at before the close of the `<body>` tag. Critical.scss files are compiled into the critical.css file called in the `<head>` tag. This is done to increase site performance so most CSS does not block or slow page rendering. Critical CSS includes things like global layouts, navigation and the header/footer blocks.
* Never alter the third party .css files found in /components-addons. These CSS files are not included when the theme is compiled but instead are added directly in Twig to certain components as Drupal libraries (libraries.yml). These are 3rd party libraries added to site for things like slideshow functionality (Slick). To override the theming added by these third party addons, use Sass in the main /components theme structure. This will prevent you changes from being lost when these third party libraries are updated.

## JS
* All custom javascript written for the site should be in component files and named for the component it is going to be used for. For example, the javascript that runs the accordion paragraph functionality is in /components/03-composites/paragraphs/accordions/accordions.js. Following this convention makes it easy to locate where javascript files are located. It also works well with Drupal's libraries system that attaches component files only where they are needed.
* Javascript should be used as a last resort since it can have a significant impact on site performance. Consider using Twig, preprocess functions or Sass to do as much as you can before implementing javascript.
* All javascript should be written in modern javascript unless it is absolutely necessary to use JQuery. Jquery is not good for performance and Drupal has been phasing our JQuery for years and eventually it will be no longer supported.
* All javascript should be written within Drupal behavior contexts. This tells Drupal that the script should only be run if it meets the provided context and is important for performance.
* All javascript files (custom and 3rd party) should be added as libraries in the libraries.yml file in the theme. These libraries are then attached to their corresponding components in Twig templates (except the global library which is used in the info.yml file). Using behaviors, contexts and libraries provides optimized javascript that works with the Drupal aggregation system.
* When writing javascript that provides user functionality (like accordions or drawers), make sure to use proper ARIA elements for accessiblity.

## Twig
* All Twig template files for the theme are in the /templates folder.
* There is a /templates/legacy folder that has older templates inherited from the older versions of the theme. These templates are larger ignored, but if you need to customize one, move it to a folder outside of the legacy folder.
* When creating new Twig templates you can get naming suggestions in your browsers code inspector by turning on Drupal development settings: /admin/config/development/settings. These settings will also tell you which template is currently in use for each section of HTML in the inspector.
* If you don't see an appropriate name for the template you are trying to create, you can add theme suggestions in the /includes .inc files to get more available template naming conventions.
* When creating new Twig templates, unless the template should have a global (or reusable) impact (like field.html.twig which runs on all fields), name your template specific to the element you need to alter to prevent it from having unknow impacts elsewhere on the site. Example: field--field-dates--event--teaser.html.twig is controlling just the dates field on the teaser view mode for the event content type. field--field-dates.html.twig would impact any field name dates anywhere on the site (except in places where a more specifically named template overrides it).
* When creating new Twig templates, always use inheritance. field--field-dates--event--teaser.html twig is inheriting field--calendar-date.html.twig which is inheriting the global field.html.twig and overriding it for specific instances. This means that any changes to field.html.twig (like new classes) will trickle down to field--calendar-date.html.twig and field--field-dates--event--teaser.html. Using inheritance helps for future maintenance/updates and is a Drupal best practice. Learn more about inheritance: 
* You can do some of the same things in either Twig or preprocess. It is up to you to decide which to use (or to use a combination of both). There is no clear win for performance or maintainability either way so go with the approach you are most comfortable with.
* To find out what variables are available for use in a Twig template, use {{ dd() }}. This will use the Twig Tweak modules functionality to find all available template variables that you can access. NOTE: Some variables may be nested deep enough that you need a more specific call to find them: {{ dd(item.content.0) }} will find the current items content for the first instance (in this case the first data in a field). If you are not finding the variables you need, you can add variables using preprocess functions.
* You can also grab variables from other things: a) `{{ dd(element['#object']) }}` can often be used from a child template (like a field template) to access the parent entity (like a node) to grab data from other fields or from the parent entity itself. This is useful if you need to combine the output of multiple fields together. b) {{ dd(item.content.0.entity.field_example) }} could be used in an entity reference field to grab the example field from whatever entity is referenced in the field. This allows you to use something like a node reference field to pull data from other referenced nodes into a field on your current node.


## Preprocess & Theme Suggestions
* All preprocess and theme suggestion functions are added in .inc files in the /includes folder of the theme. These .inc files are then called in the .theme file.
* Inc files are named for the parts of the site they impact.
* Preprocess functions are mostly used to process complex logic or functions that could not be done in Twig templates. Preprocess functions can also be used to create new variables for Twig templates or to pass variables from unrelated entities to Twig templates. For example, the block level templates in Twig cannot access node level data so a preprocess function can be used to detect if the current route a user is on is a node and if so to load the node and pass some of its data to the block level as variables. We're doing this in the branding block to detect if the current node is a microsite and if so to access the logo image field of referenced microsite taxonomy term to grab the logo file and render it in place of the OHE logo usually used in the branding block.  
* Theme suggestions are used to provide more template naming conventions to the theme.
* Preprocess and theme suggestions for follow PHP best practices for formatting and comments.

## Accessibility
* Any element that you theming (either with SASS, JS, Twig or Preprocess) should be theming with WCAG 2.2 AA standards in mind. The page the element is on should be run through an accessiblity checker to make sure its compliant. You can use Wave, aXe dev tools or Google Lighthouse for this.
* All user interactive elements (like accordions) should use the proper ARIA elements.
* All form inputs must have labels. If you want, the label can be visually hidden using either the .visually-hidden class or the @include visuallyHidden; mixin in SASS.
* All elements must be able to be navigated by keyboard.
* When coding header (`<h2>`,`<h3>`, etc) elements in Twig, preprocess or JS, make sure you are using the proper heading levels. If you are unsure of the proper heading level (for example in a paragraph element that could be used in different places on the page), use a `<div>` for a wrapper instead.
* Add colors used in Sass must meet minim contrast ratios. 4.5:1 for small text (18px or less), 3:1 for larger text or icons.
* All links/buttons muse have hover and focus indicators. Focus indication can be left to the browser, but hover states should include at least two visual change indicators (like changing the color and underline).

## Performance
* Any external JS libraries needed should be added to the site /components-addons.
* All JS and external libraries should be attached to the component that needs them by adding them as a Drupal library in libraries.yml and then calling them in the Twig file for the component:  {{ attach_library('citizen_dart/library_name') }}.
* All JS should be modern vanilla javascript unless it is absolutely neccessary to use JQuery.
* All JS should be wrapped by a Drupal behavior using a proper context (see JS section).

## Admin Theming
* Some admin elements (like the primary tabs rendered on the front side of the site) are themed in the Citizen Dart theme 04-assembly files, but any changes to the Gin admin theme need to be done in the Citizen Custom module /css/admin.css and /js/admin.js files.
* Keep admin theming changes as minimal as possible. Since Gin is a contrib theme custom admin theming can cause conflicts and errors with future Gin or Drupal core updates.
* Since admin theming changes are expected to be minimal (and mostly involve custom paragraph icons), we do not uses Sass for admin theming. Just straight CSS in the admin.css file.