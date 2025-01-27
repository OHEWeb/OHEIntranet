(function (Drupal) {
  Drupal.behaviors.citizenGpaCalculator = {
    attach: function (context, settings) {
      // Find elements and ensure behavior is attached only once.
      once('gpaCalculator', '#calculate-gpa', context).forEach((element) => {
        element.addEventListener('click', function () {
          const gradeValues = {
            a1: 4.0,
            a2: 3.7,
            b1: 3.3,
            b2: 3.0,
            b3: 2.7,
            c1: 2.3,
            c2: 2.0,
            c3: 1.7,
            d1: 1.3,
            d2: 1.0,
            d3: 0.7,
            f1: 0,
          };

          let totalPoints = 0;
          let totalClasses = 0;

          for (const [key, value] of Object.entries(gradeValues)) {
            const count = parseFloat(document.querySelector(`#${key}`).value) || 0;
            const points = count * value;
            document.querySelector(`#${key}_calc`).value = points.toFixed(2);
            totalPoints += points;
            totalClasses += count;
          }

          const gpa = totalClasses > 0 ? (totalPoints / totalClasses).toFixed(2) : 0;

          document.querySelector('#total-points').textContent = totalPoints.toFixed(2);
          document.querySelector('#total-classes').textContent = totalClasses;
          document.querySelector('#gpa-value').textContent = gpa;
        });
      });
    },
  };
})(Drupal);
