/**
 * Stisla JS - Main template script
 * Refined for Dragon Topup
 */
(function($) {
  "use strict";

  // Sidebar toggle logic
  $('[data-toggle="sidebar"]').on('click', function(e) {
    e.preventDefault();
    var body = $('body');

    if ($(window).width() <= 991) {
      if (body.hasClass('sidebar-show')) {
        body.removeClass('sidebar-show');
      } else {
        body.addClass('sidebar-show');
      }
    } else {
      // Desktop toggle (mini sidebar logic can go here)
      // For now just toggle a class if needed
    }
  });

  // Handle overlay click
  $(document).on('click', '.sidebar-overlay', function() {
    $('body').removeClass('sidebar-show');
  });

  // Sidebar dropdown toggle
  $('.main-sidebar .sidebar-menu li a.has-dropdown').on('click', function(e) {
    e.preventDefault();
    var $this = $(this);
    var $parent = $this.parent();

    if ($parent.hasClass('active')) {
      $parent.removeClass('active');
      $this.next('.dropdown-menu').slideUp();
    } else {
      $parent.addClass('active');
      $this.next('.dropdown-menu').slideDown();
    }
  });

  // Ensure sidebar is hidden on resize if width increases
  $(window).resize(function() {
    if ($(window).width() > 991) {
      $('body').removeClass('sidebar-show');
    }
  });

  // Tooltip init
  $('[data-toggle="tooltip"]').tooltip();

  // Dismiss alerts auto
  setTimeout(function() {
    $('.alert-dismissible').fadeOut(500, function() {
      $(this).remove();
    });
  }, 5000);

})(jQuery);
