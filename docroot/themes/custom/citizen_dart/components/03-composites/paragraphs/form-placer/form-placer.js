(function (Drupal, once) {

  Drupal.behaviors.refundFormControl = {
    attach: function (context, settings) {
      once('refundForm', '#refund-form-controls .ec-button', context).forEach(refundControl => {
        refundControl.addEventListener('click', function (e) {
          e.preventDefault();
          const controlledForms = document.querySelectorAll('.controlled-form').forEach(function (conForm) {
            conForm.classList.remove('displayed');
            conForm.classList.add('hidden');
            conForm.setAttribute('aria-hidden','true');
          });

          let control = this.getAttribute('aria-controls');
          let form = document.getElementById(control);
        
          if (this.classList.contains('invis')) {
            this.classList.remove('invis');
            this.classList.add('vis');
            this.setAttribute('aria-expanded', 'true');
            form.classList.remove('hidden');
            form.classList.add('displayed');
            form.setAttribute('aria-hidden', 'false');
          } else {
            this.classList.remove('vis');
            this.classList.add('invis');
            this.setAttribute('aria-expanded', 'false');
            form.classList.remove('expand');
            form.classList.add('collapse');
            form.setAttribute('aria-hidden', 'true');
          }
        });
      });
    }
  }

})(Drupal, once);
