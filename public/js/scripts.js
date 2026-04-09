/**
 * Scripts.js - Custom scripts for Stisla template
 */
(function($) {
  "use strict";

  // NiceScroll for sidebar
  if ($.fn.niceScroll) {
    $(".main-sidebar").niceScroll({
      cursorcolor: "#c1c1c1",
      cursoropacitymin: 0,
      cursoropacitymax: .8,
      cursorwidth: "5px",
      cursorborder: "0",
      cursorborderradius: "5px",
      autohidemode: "leave"
    });
  }

  // Active dropdown in sidebar
  var currentUrl = window.location.href;
  $(".sidebar-menu a").each(function() {
    if (this.href === currentUrl) {
      $(this).parent().addClass("active");
      $(this).parents(".dropdown").addClass("active");
    }
  });

  // Search toggle for mobile
  $('[data-toggle="search"]').on('click', function(e) {
    e.preventDefault();
    $('.search-element').toggleClass('active');
  });

  // Form needs-validation
  var forms = document.querySelectorAll('.needs-validation');
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });

})(jQuery);
