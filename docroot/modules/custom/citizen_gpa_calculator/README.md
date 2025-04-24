 # Citizen GPA Calculator

 ## Overview
 The Citizen GPA Calculator is a custom Drupal module that provides a block allowing site visitors to calculate their Grade Point Average (GPA) in real time. The calculator assumes equal credit weighting for all classes and uses client-side JavaScript for instant computation.

 ## Dependencies & Requirements
 - Drupal core version ^10 || ^11
 - PHP 8.0 or higher (as required by Drupal 10+)
 - JavaScript enabled in the browser
 - Libraries defined in `citizen_gpa_calculator.libraries.yml`, including:
   - `core/drupal` for Drupal behaviors and settings

 ## Installation
 1. Place the module folder `citizen_gpa_calculator` in your `modules/custom` directory.
 2. Enable the module via Drush or the Drupal admin UI:
    ```sh
    drush en citizen_gpa_calculator -y
    ```
 3. Go to **Structure » Block layout**, place the **GPA Calculator** block in the desired region, and save.

 ## Features
 - **Block Plugin**: Defines a Block via `src/Plugin/Block/CitizenGpaCalculatorBlock.php`, which:
   - Implements `build()` to attach the calculator markup and asset library.
   - Uses `buildGpaCalculatorMarkup()` to render an HTML form with grade inputs.
 - **Asset Library**: Declared in `citizen_gpa_calculator.libraries.yml`:
   - `css/citizen_gpa_calculator.css` for table styling, shading, and responsive layout.
   - `js/citizen_gpa_calculator.js` for client-side computation and formatting.
 - **Client-Side Calculation**: The JavaScript behavior (`Drupal.behaviors.citizenGpaCalculator`):
   - Registers a click handler on the **Calculate GPA** button.
   - Reads numeric input values, multiplies by grade point values, and displays totals.
   - Calculates GPA as total points divided by total classes, formatted with minimal decimals.

 ## File Structure
 ```text
 citizen_gpa_calculator.info.yml       # Module metadata
 citizen_gpa_calculator.libraries.yml  # Asset library definitions
 css/
 └─ citizen_gpa_calculator.css         # Styling for the calculator
 js/
 └─ citizen_gpa_calculator.js          # GPA computation logic
 src/
 └─ Plugin/
    └─ Block/
       └─ CitizenGpaCalculatorBlock.php  # Block definition and markup builder
 ```
