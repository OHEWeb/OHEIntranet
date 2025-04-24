# Citizen Forms Module

## Overview
The **Citizen Forms** module is a custom Drupal module that extends the Webform and Entity Print modules to provide client-specific form enhancements, dynamic dropdowns, PDF generation, and content protection features.

## Dependencies & Requirements
- Drupal core: ^10 || ^11
- PHP: 8.0+ (for `str_contains`)
- drupal:webform
- drupal:entity_print

## Installation
1. Place the `citizen_forms` folder in `modules/custom/` within your Drupal installation.
2. Enable the module (e.g., via `drush en citizen_forms -y` or the Drupal UI).
3. Ensure dependencies (`webform`, `entity_print`) are installed and enabled.
4. Configuration files in `config/install/` will be imported automatically upon enabling.
5. Clear caches: `drush cr`.

## Features
- **Dynamic Webform Enhancements**
  - School Name dropdown options (`citizen_forms_update_school_name_options`)
  - Aid Program dropdown options (`citizen_forms_update_aid_program_options`)
  - Academic Year dropdown options (`citizen_forms_update_academic_year_options`)
- **PDF Generation on Submission**
  - "Save and Print (PDF)" button via `SaveAndPrintHandler` plugin (`src/Plugin/WebformHandler/SaveAndPrintHandler.php`)
  - Hidden PDF download URL field managed in `citizen_forms_add_pdf_download_url`
- **Student Refund Form Customization**
  - AJAX-driven add/edit/delete student rows via `citizen_forms_add_student_ajax_callback`
  - Student data table builder: `citizen_forms_get_student_data_table`
  - Hidden JSON field to store student row data
- **Reset Button**
  - Custom reset handler `citizen_forms_reset_handler` to delete submission and redirect to a configured node
- **Content Protection**
  - Password-protected basic page (node ID 636) using `SledsPasswordForm` (`src/Form/SledsPasswordForm.php`) and `hook_entity_view_alter`
  - Password stored in config (`config/install/citizen_forms.settings.yml`)
- **Disclaimer Popup for Paragraphs**
  - Implements `hook_preprocess_paragraph` to render disclaimer block and attach `disclaimer_popup` library
- **Theme Hooks & Templates**
  - Custom `hook_theme` implementations for print view templates in `templates/`

## File Structure
```
citizen_forms/
├── citizen_forms.info.yml
├── citizen_forms.module
├── citizen_forms.libraries.yml
├── config/
│   ├── install/           # Default configuration
│   └── schema/            # Configuration schema
├── css/                   # Stylesheets
├── js/                    # JavaScript behaviors
├── src/
│   ├── Form/
│   │   └── SledsPasswordForm.php
│   └── Plugin/
│       └── WebformHandler/
│           └── SaveAndPrintHandler.php
├── templates/             # Twig templates for prints and data
└── README.md              # This overview
```
