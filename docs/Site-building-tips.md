# Site Building Tips & Best Practices

This guide outlines the Electric Citizens best practices regarding Drupal site building configuration.

It includes tips on:

* Content Type Configuration
* Fields
* Form Displays
* Manage Display settings and layout builder
* Paragraphs
* Media
* Taxonomies
* Blocks
* Views
* Webforms

## Cardinal Rule

Consistency is key. Pretty much everything you'll need to build or change on the site has an existing configuration you can reference.  

## Content Types

### General Settings
* The content type name should be as short as possible. You'll use the name in Twig, theming and likely in the URL alias so shorter is almost always better.
* Always add a description that lets editors know the purpose of the content type.
* Submission settings: Preview should always be optional, you can rename the Title field if it makes sense, but using Title keeps things consistent for editors. We typically never use submission guidelines.
* Publishing Options: Published should always be checked as should create new revisions. If using workflow, you'll need to enable the content type in the workflow configuration. Promotion and sticky should never be checked.
* Language settings:  Ignore. If using multilingual, these will be set elsewhere.
* Display Settings: Always disable.
* Add another settings: Always use Display the Add another tab.
* Menu settings: Only enable menus if the nodes for this content type belong in the menu. This is usually only true fro basic pages and landing pages. If the nodes do go in a menu, only enable the menus they should go in (typically the main and microsite menus).
* Scheduler:  Scheduling is typically only used for timely content like news and events. You can enable scheduler for any content type but there is a small performance impact so only use when necessary.
* URL Alias: All content types should have a URL alias pattern set. Otherwise the URL for the nodes of that type will be /node/123 (whatever the numeric node ID is). You can set the URL alias pattern here: /admin/config/search/path/patterns
* Metatags configuration: Drupal metatag configuration is a trickle down system so new content types will automatically inherit first the global configuration, then the content specific configuration, then any content type specific configuration set. Usually, you do not need to set content type specific configuration. However, you may want to do so in some cases. For example, if you create a content type that should not be displayed to end users, you'll want to create content type specific configuration for it to assign noindex, nofollow, notranslate, etc metatags so Google ignores the nodes.

### Manage Fields

* Whenever possible, reuse fields. Fields can be reused as long as they are on the same entity type. For example, content types can use fields from other content types but not from paragraphs or blocks. When not to reuse fields:  a) The name is significantly different or would be misleading even though the field purpose is the same. b) You need a different number of allowed entry values (single vs unlimited).
* Naming: The field label should generally match the machine name and both should be a short as possible while still being descriptive. The label can (and should) be different if the field is a reused field that may have aslightly different purpose or if the label needs to be more than 3 words and the machine name would be long.
* Help text: Ideally the field label and configuration would be clear enough that no help text is needed. For example, its pretty obvious what an address field is used for so no help text is needed. Using too much help text is as bad as using none since editors will tend to gloss over lengthy or overly used help text. It can be helpful when it is not clear what an editor should enter or in the case of things like images where a certain size is expected.
* For new and reused fields, check other entity types for similar fields and how they are configured. Consistency is best.
* List fields vs taxonomy references: List fields and taxonomy reference fields are often used for the same functionality. They both enabled editors to select from a list of pre-defined options which can then be used to do things like filter views, create custom lists using the content placer or display pre-defined data on the node. A list field should be used whenever the options are not expected to ever change. A taxonomy reference field should be used if the options may change. If in doubt, use a taxonomy for it to be future proof.
* Text field variations:  Text (plain) is the shortest text field and is general used for single word or short phrase text entry. Text (plain, long) should be used if multiple sentences of text should be able to be entered but editors should not be allowed to put text into bullets or format it as bold or add links or images. Text (long, formatted) should be used for any text field where WYSIWYG content should be allowed to be entered. In order to keep the design of the site as consistent and clean as possible, this field type should be used sparingly. If formatted text is allowed, only enable the Basic HTML or Limited HTML (never both) formats. Limited HTMl has less options and will keep things cleaner. Basic HTML allows editors to do more things but can lead to a messier final output. 
* If you don't see the type of field you need to add, look for a contrib module that may provide the functionality.

### Manage Form display

* Almost every entity type in Drupal has a manage form display. All fields added to the entity type will automatically be added to the form display and whatever default settings the module that controls the field defines will be used. In most cases the default settings are fine.
* You can drage the fields into whatever order you want on the form display. Typically the fields should match the order they will be rendered on the display output on the front end (manage display or layout builder settings).
* Consistency is very important for form displays because form displays are what define the forms editors use to create content. You'd never want to have the title field in the middle of a node form when its at the top on all other node forms. Check other entity types to see how their forms are structured and what form settings similar fields use.
* Form groups can be created to house fields that have similar purpose (for example putting contact name, email and phone in a contact form group). We typically use the Details form group and keep it closed to save space on the node. This creates an accordion-like group for the fields inside it. You can also use a Details (sidebar) form group to move nodes in the node form sidebar (which is handy for short fields involving SEO or access). 
* Some options besides fields are included on a all nodes. These can include authoring settings, content moderation (workflow) settings, promotion and sticky options and scheduler. These options will almost always arrange themselves in the sidebar in an order preset by Drupal that you cannot adjust. Even those these form options arrange themselves, its cleaner if they are always at the bottom of the form display and if they follow the same order as on other content types.
* Disabled:  Fields and options can be disabled (hidden from the node form) by moving them into the bottom Disabled section. Most node options (promotion, sticky, scheduler, etc) will start here and will need to be dragged up to the form display to be enabled. Field groups will also start as disabled after being created. Fields will always start as enabled. Typically fields should never be disabled (if its hidden on the node display there is not opint in having the field on the content type) but there are some exceptions: a) A field that has a default value set that should never be altered (like the List Widget field on some content types). b) An existing field should no longer be used by editors but you don't want to lose the data for the field in case it is needed in the future. Deleting a field will remove all data from the database for that fields use on the content type (if the field exists on other content types that data will not be lost or altered). Disabling a field will keep its data in the database.


### Manage Display
* All entity types can have multiple display modes created in Structure > Display Modes > View Modes.
* Content types typically have a default display mode (for the full node display) and a teaser view mode (for use in Views).
* Content types always use layout builder for their default display. Even if the content type is for internal use and will not be displayed to end users (like alerts or the support book), using layout builder will do two very important things: 1) It will allow you display the node title which Drupal does not do by default. 2) It will inherit some global layout and node theming that is based on classes added by layout builder.
* New fields are automatically added to layout builder at the bottom of the first definied section. If you added field that is not meant to be displayed to end users, you'll need to edit the layout builder config to remove it.
* We typically do not allow content item layouts to be customized (a checkbox when enabling layout builder). Customize layouts means site managers can edit the individual layout of nodes. We allow this for landing pages to add things like the home page intro block, but it is generally a bad idea because customized nodes are taken out of the configuration flow—meaning future changes to the content type display settings will not be included on customized nodes. 
* As with other settings, consistency is key. Look at the layout builder settings and the field configurations inside of layout builder on other content types to see how things are generally structured. The layout builder configuration forms can also be quite confusing for editors.
* When adding layout sections to layout builder, only use these layouts: One Column, Two Column Quad Split, Two Column Sidebar Left, Two Column Sidebar Right and Two Column Staggered Right. These layouts are pre-themed and all except One Column were built by EC so they will work with little to no adjustment. Other layouts are provided by core Drupal (or other modules) and are not themed so using them will require more work and will less consistent layouts for the end user.
* When adding anything to a layout section, the way to do it is by clicking Add Block. Do not be mislead by this. Drupal calls many many things blocks when few things are truly blocks in regards to content. Typically what you will add to layout builder sections are fields.
* When adding fields to layout builder, always select them from the Content Fields section and not the Content Blocks section. Content blocks inherit block templates that will cause havoc when theming.
* We typically never display field labels. Usually if they are used its for inline labels. If the field does need to show a label we typically display the block title. We do this because the block title can be customized in layout builder and because it automatically displays as an h2, which is good for accesibility.
* The default display for contnt types is the only display that should ever use layout builder. Using it for teasers or paragraphs/blocks/taxonomy terms/etc can easily cause inception layouts (layouts within layouts) which makes theming very tricky.
* Teaser view modes will automatically inherit a the node--teaser.html.twig template. This template brings in their node title as an H2 linked to the node (since node titles cannot be added to displays that do not use layout builder). It is typically necessary to create content type specific teaser templates to alter the node title setup or the HTML of the teaser.  You can do this by copying the node--teaser.html.twig template and renaming it: node--example--teaser.html.twig.
* Some content types may have view modes besides just default or teaser. This is because we want different displays of their content in different places (for example, teaser in the main views list but listing in the content placer customized views list).
* By default, all published content type nodes will be visible to end users. In some cases though, this is not desired—like the support book or alerts. To prevent end users from accessing published nodes for a content type, copy the page--support-book.html.twig template and rename it to the name of your content type. page--example.html.twig. This template has logic that checks if the user is logged in before displaying the content.

## Paragraphs

* Paragraphs are way of including reusable sets of fields on other entities (typically content types).
* For the most part, paragraphs are added to content types in the Sections field. This allows them to be added as needed and rearranged (using the layout paragraph module) by editors. The main exceptions to this are paragraphs intended for very specific use cases (like the financial aid contact on institutes) or child paragraphs (an individual accordion item in the accordions group).
* When adding a paragraph you should set a description. This description is simply to identify the purpose of the paragraph to other site builders—editors never see it. 
* After creating a paragraph you need to enable it on a paragraphs (entity reference revisions) field on a content type in order for editors to use it. When adding a paragraph to a field that allows multiple paragraphs its always a good idea to drag them into alphabetical order. This makes it eaasier for editors to find what they are looking for.
* When creating a paragraph, never enable the Layout Paragraphs setting on the paragraph unless you are creating a layout section wrapper paragraph (which you should probably not be doing). Defining whether or not the paragraph will work in layout paragraphs is done in the paragraphs field form display configuration on the content type. For the paragraphs field on content types that are set to use layout paragraphs, any enabled paragraph will automatically be available for use in layout paragraphs.
* Paragraphs do not have individual permissions you can set per paragraph bundle. However, if this is needed you can add the Paragraph Type Permissions module to allow individual paragraph permissions. We typically do not use this because there is generally not a need and because it causes very poor performance in the permissions UI due to the amount of permissions it adds.
* Fields and form display on paragraphs work exactly like they do on content types.
* When used on a content type that uses layout paragraphs (you can check the form display of the paragraphs field to detect this), you will need to add a custom icon for the paragraph. We do this using the Citizen Custom module to give editors a visual clue to the type of paragraph they are adding to the layout section. We download the icon from Material.io icons, put it in the icons folder in the custom module and add a small bit of CSS in the admin.css file of the custom module to allow the specific paragraph to add its icon to the button. There is an icon option in the UI when creating new paragraphs but we do not use this option because it doesn't work with layout paragraphs and icons added this way are treated as content so they don't transfer from environment to environment like an icon added via the custom module does.

### Paragraph displays

* We typically have two view displays (manage display tab) enabled for paragraphs: Default (shown to the end user) and Preview (shown on the node form for existing paragraphs). 
* The default display for paragraphs should be treated like the teaser for nodes. Layout builder should never be used (to avoid inception layouts). Only fields should be displayed, never extraneous module added settings (like entity print or search API things).
* The preview display should always include the minimum amount of information to allow an editor to recognize the paragraph content on the node form. If an image is included in the paragraph preview (it typically is), it should always be rendered as a thumbnail using the paragraph preview image style.

## Media
* Media refers to the image, document and video media types—not their actual file or embed contents. 
* Media types are like paragraphs in that they can have fields added to them, their form displays can be set and they can have different manage display settings so that different styles can be used to format images or to resize videos.
* Most places documents, videos or images are added to the site they are created or referenced as media entities. Media entities live in the media library and are reusable. An exception to this is the user image field because those images should not be accessible in the library.
* Because media entities are reusable, once added to the site they can only be edited in the main media UI (/admin/content/media). 
* Any edits to a media entity will be global changes and will affect everywhere the media is used.
* We typically do not allow media to be deleted. This is because if a media entity is deleted, but it is being used in a field on the site, the node it is used on will have a fatal error. 

## Taxonomy

* Never, ever, ever, never delete a term in the List Widget vocabulary.
* Taxonomy in Drupal is made up of two things: 1) The Vocabulary that groups a set of terms and is referenced from other areas of the site (example: Years ). 2) The individual taxonomy Terms that are created in the vocabulary. (example: 2025)
* Taxonomy vocabularies are never shown to the end user. We have a page--taxonomy.html.twig that prevents access for logged out users. The reason for this is that taxonomy terms require a different theming setup than nodes and work differently in search. There is also typically no value in showing the terms to end users because they are typically just used as a categorization method or for views filters.
* Typically taxonomy vocabularies do not have fields beyond just the name (like node titles) and the description. This is because mostly terms are just referenced in fields on content types to categorize nodes or other entities (like Years is used to categorize Media). 
* If the vocabulary does not have any custom fields added to it, we typically just have the name field enabled on the form display. This is because the description field is typically never used anywhere so there is no point in having it on the edit form.
* Taxonomy terms can be nested in the same way that menu links can, but there is typically no need to do so. Terms are usually only shown to the end user in Views exposed filters or in some cases on the node display. Nesting is typically not helpful in either case. There is a setting in views exposed vocabular filters that will show term nesting heirarchy by adding a '–' ahead of the children terms but this is typically not helpful to users. Exceptions may be vocabularies that have dozens of terms that would be overwhelming without being nested.
* Because we typically never show taxonomy terms to end users and we usually just use the name field, we typically never alter the default displays settings or do any theming for them.
* Taxonomies can have permissions set per vocabulary. Usually, content managers and site managers are allowed to create/edit/delete taxonomy terms in vocabularies, but there are some vocabularies that are restricted to administrators. This is because these taxonomies have serious content or development implications. For example, if a List Widget term is deleted any custom list using that term (like a custom list of news) will break and even if the term is added back, its data will be lost from the database so ALL news nodes on the site would need to be manually updated to re-reference the term in order for custom lists to work again.

## Blocks
* Most things shown to the end user in Drupal are blocks or some sort, but when we talk about blocks here, we are talking about blocks created by editors in the custom block library (/admin/content/block-content).
* Blocks are a way to add reusable content to the site.
* Blocks are defined by their block types. These function the same as paragraph types.
* Block types can have permissions set per type. Typically only site managers are allowed to work with blocks.
* In order for blocks to be visible to an end user, they must be added using one of the following methods: a) Added to block layout (/admin/structure/blocks). b) Added to a content type using layout builder or in the case of the home page added to the node directly by customizing the layout builder settings for that node. c) As a menu button block added to the TB Mega Menu configuration. d) Added to a node section using hte block placer widget (not all blocks are available in the block placer). e) Referenced directly in a Twig template. 
* Blocks added to block layout or added to a content type using layout builder count as configuration so the change must be made locally and pushed up through the development workflow. Blocks added via Twig must also be done locally. Blocks added to nodes using layout customization (like the home page intro) or added to sections using the block placer widget count as content so the change needs to be done on the live site. Blocks added to the TB Megamenu configuration must also happen on the live site since that configuration is ignored. 

## Views
* Views are ways for Drupal to display and alter lists of content—typically nodes.
* Views are used on the both the admin side and to display content on the front-side. Most of the admin side views (like /admin/content) are system views set by default. Front-side views are defined specifically for this site. 
* Views displayed on the front-side are typically named for the content types they display. Exceptions to this are Search API database index views like College Search and Site Search.
* Views are the parent wrapping element, but what is displayed on the site is actually the views display element. Views can have multiple displays configured.
* When creating a new view display, you'll pretty much always want to use a views embed. Views embeds can be added to the page using the content placer widget—although you'll need to configure the content placer to allow the view. If the view is going to be added to all nodes of a content type, you should create a views block display and add it to the content type using layout builder. The only time you'll want to use a views page is if you are creating an /admin report for use on the back side of the site.  
* View displays should pretty much always render view modes (like the teaser view mode) instead of fields. Using view modes allows the teaser configuration to be reused by different view displays and view mode fields are more easily customized than views field. Exceptions to this general rule are: a) You need to use a views field for grouping. b) You need a field for use in a combined keywords filter. c) You want a very simple display (like just the node title) that does not need enough info to warrant a view mode.
* When creating a view and/or a display, you should always update the machine name and the display label to reflect the content of the view/display. If there are multiple displays on a view and they are all named embed_1, embed_2, block_1, etc it can be very difficult to determine what they are actually used for.
* View displays have a lot of settings and they don't make it very clear what they do. When creating or updating a view, we suggest looking at another view display and using pretty much the same settings.
* Unlike entities which can have their permissions set in the /admin/people/permissions UI, view displays have a very limited set of permissions set directly in the view display.

## Webforms
* Webforms in this site come in two different types. Some are regular standard webforms (like the contact form) that can be configured directly on the live site. Other webforms are dynamic forms from the old site that use webforms as their based but have be custom funcitonality implemented via the citizen_forms custom module. There is no way to tell the difference between the two types in the UI. The best thing to do is to memorize the custom form names (documented elsewhere) and to not alter those forms outside of the documented updates methods.
* Simple default webforms can be created and configured as needed. Webforms count as configuration but their configuration is ignored so that they can be altered by site managers directly on the live site.
* Even default webforms can have very complex configuration setups. There are a ton of options provided by the webforms module. The best way to familiarize yourself with webform configuration is to watch the help videos provided when configuring a form.
* Webform inputs are called 'elements'. When adding elements to a form, its best to stick with most common ones: text, textarea, email, address, phone, radios, checkboxes  and file uploads. Because there are so many elements that can be added to forms, not all the elements are themed. If you add an element to a form and it looks strange or unfinished, you'll need to theme it locally and push that theming up to the live site.
* The settings tab of webforms has many subtabs. Generally these can be left as the defaults. You may want to alter the confirmation and email settings however. To do this, its best to look at an existing form like the Contact form for and to base your settings off of it.
* Webforms can be accessed by end users using their direct URL: /form/form-name. This is necessary for some of the custom dynamic forms. However, its usually better to add the webform to a basic page or landing page using the form placer widget. Forms added to pages are automatically included in site search and can have other content added to the page around them. 
