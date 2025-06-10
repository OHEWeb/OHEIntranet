<?php

namespace Drupal\citizen_gpa_calculator\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides a GPA Calculator block.
 *
 * @Block(
 *   id = "citizen_gpa_calculator_block",
 *   admin_label = @Translation("GPA Calculator"),
 *   category = @Translation("Custom"),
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
        'thead',
        'tbody',
        'tr',
        'td',
        'th',
        'caption',
        'div',
        'p',
        'span',
        'label',
        'ol',
        'li',
      ],
      '#attached' => [
        'library' => [
          'citizen_gpa_calculator/citizen_gpa_calculator',
        ],
      ],
    ];

    return $build;
  }

  /**
   * Builds the HTML markup for the GPA calculator.
   *
   * @return string
   *   The HTML markup for the GPA calculator.
   */
  protected function buildGpaCalculatorMarkup() {
    $grades = [
      'a1' => ['label' => 'A+, A', 'value' => '4.0'],
      'a2' => ['label' => 'A-', 'value' => '3.7'],
      'b1' => ['label' => 'B+', 'value' => '3.3'],
      'b2' => ['label' => 'B', 'value' => '3.0'],
      'b3' => ['label' => 'B-', 'value' => '2.7'],
      'c1' => ['label' => 'C+', 'value' => '2.3'],
      'c2' => ['label' => 'C', 'value' => '2.0'],
      'c3' => ['label' => 'C-', 'value' => '1.7'],
      'd1' => ['label' => 'D+', 'value' => '1.3'],
      'd2' => ['label' => 'D', 'value' => '1.0'],
      'd3' => ['label' => 'D-', 'value' => '0.7'],
      'f1' => ['label' => 'F', 'value' => '0'],
    ];

    $output = '<ol>
<li>Enter the number of each grade you have received.</li>
<li>Press the <b>Calculate GPA</b> button.</li>
</ol>';
    $output .= '<p class="note-blue">Note: This calculator requires Javascript and assumes that the credits of all your classes are equally weighted.</p>';
    $output .= '<form name="gpaCalc">';
    $output .= '<div class="table-responsive">';
    $output .= '<table class="table">';
    $output .= '<caption class="gpa-caption">GPA Calculator</caption>';
    $output .= '<thead>
                  <tr>
                    <th scope="col" class="text-align-left">Grade</th>
                    <th scope="col">Number</th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col" class="text-align-right">Grade Points</th>
                  </tr>
                </thead>';
    $output .= '<tbody>';

    $shade = true;
    foreach ($grades as $key => $grade) {
      $row_class = $shade ? 'shade' : '';
      $output .= sprintf(
        '<tr class="%s">
          <td><label for="%s"><b>%s</b></label></td>
          <td><input type="text" title="Enter total %s grades" name="%s" id="%s" size="3"></td>
          <td>x</td>
          <td class="text-align-right">%s</td>
          <td>=</td>
          <td><input type="text" title="total %s grade points" name="%s_calc" id="%s_calc" size="3" disabled></td>
        </tr>',
        $row_class,
        $key,
        $grade['label'],
        $grade['label'],
        $key,
        $key,
        $grade['value'],
        $grade['label'],
        $key,
        $key
      );
      $shade = !$shade; // Alternate row shading.
    }

    $output .= '</tbody>';
    $output .= '</table>';
    $output .= '</div>';
    $output .= '<br />';
    $output .= '<p><input type="button" value="Calculate GPA" id="calculate-gpa"></p>';
    $output .= '<br />';
    $output .= '<div class="table-responsive">';
    $output .= '<table class="table">';
    $output .= '<caption class="gpa-caption">Results</caption>';
    $output .= '<tbody>
                  <tr>
                    <th scope="row" class="text-align-right"><label for="total-points" id="total-points-label">Total Points</label></th>
                    <td><input type="text" name="total-points" id="total-points" size="4" aria-labelledby="total-points-label"></td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-align-right"><label for="total-classes" id="total-classes-label">Total Classes</label></th>
                    <td><input type="text" name="total-classes" id="total-classes" size="4" aria-labelledby="total-classes-label"></td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-align-right"><label for="gpa" id="total-gpa-label">Your Grade Point Average</label></th>
                    <td><input type="text" name="total-gpa" id="gpa-value" size="4" aria-labelledby="total-gpa-label"></td>
                  </tr>
                </tbody>';
    $output .= '</table>';
    $output .= '</div>';
    $output .= '</form>';

    return $output;
  }
}
