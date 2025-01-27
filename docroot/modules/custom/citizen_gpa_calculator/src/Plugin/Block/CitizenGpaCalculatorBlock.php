<?php
namespace Drupal\citizen_gpa_calculator\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides a GPA Calculator block.
 *
 * @Block(
 *   id = "citizen_gpa_calculator_block",
 *   admin_label = @Translation("Citizen GPA Calculator Block"),
 * )
 */
class CitizenGpaCalculatorBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    // Generate the markup for the GPA calculator.
    $markup = $this->buildGpaCalculatorMarkup();

    $build = [
      '#type' => 'markup',
      '#markup' => $markup,
      '#allowed_tags' => [
        'form',
        'input',
        'button',
        'table',
        'tr',
        'td',
        'th',
        'div',
        'p',
        'span',
      ],
      '#attached' => [
        'library' => [
          'citizen_gpa_calculator/citizen_gpa_calculator',
        ],
      ],
    ];
    // Return the render array.
    return $build;
  }

  //  public function build() {
  //    return [
  //      '#markup' => $this->buildGpaCalculatorMarkup(),
  //      '#attached' => [
  //        'library' => [
  //          'citizen_gpa_calculator/citizen_gpa_calculator',
  //        ],
  //      ],
  //    ];
  //  }

  /**
   * Builds the HTML markup for the GPA calculator.
   *
   * @return string
   *   The HTML markup for the GPA calculator.
   */
  protected function buildGpaCalculatorMarkup() {
    $grades = [
      'a1' => 'A+, A (4.0)',
      'a2' => 'A- (3.7)',
      'b1' => 'B+ (3.3)',
      'b2' => 'B (3.0)',
      'b3' => 'B- (2.7)',
      'c1' => 'C+ (2.3)',
      'c2' => 'C (2.0)',
      'c3' => 'C- (1.7)',
      'd1' => 'D+ (1.3)',
      'd2' => 'D (1.0)',
      'd3' => 'D- (0.7)',
      'f1' => 'F (0)',
    ];

    $output = '<form id="gpa-calculator">';
    $output .= '<table class="gpa-calculator-table">';
    $output .= '<tr><th>Grade</th><th>Number</th><th>Grade Points</th></tr>';

    foreach ($grades as $key => $label) {
      $output .= sprintf(
        '<tr>
          <td>%s</td>
          <td><input type="number" id="%s" class="grade-input" min="0" value="0"></td>
          <td><input type="text" id="%s_calc" class="grade-points" readonly></td>
        </tr>',
        $label,
        $key,
        $key
      );
    }

    $output .= '</table>';
    $output .= '<button type="button" id="calculate-gpa" class="calculate-button">Calculate GPA</button>';
    $output .= '<div id="gpa-results">
                  <p>Total Points: <span id="total-points">0</span></p>
                  <p>Total Classes: <span id="total-classes">0</span></p>
                  <p>Your GPA: <span id="gpa-value">0.00</span></p>
                </div>';
    $output .= '</form>';

    return $output;
  }

}
