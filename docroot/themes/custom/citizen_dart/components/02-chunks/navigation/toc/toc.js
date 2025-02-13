(function ($, Drupal, once) {

  Drupal.behaviors.tocAnchors = {
    attach: function (context, settings) {
      $(once('smoothscroll', '.section-table-of-contents', context)).each(function(){
        // Smooths scrolling to clicked anchors.
        $('.toc-section-link').click(function(e){
          e.preventDefault();
          var anchor = $(this).attr('href');
          setTimeout(function(){
            $('html, body').animate({
                 scrollTop: $(anchor).offset().top - 200
             });
          }, 20);
        });
     });
    }
  };

  })(jQuery, Drupal, once);
