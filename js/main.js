(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner(0);
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.navbar').addClass('sticky-top shadow-sm');
        } else {
            $('.navbar').removeClass('sticky-top shadow-sm');
        }
    });


    // testimonial carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1500,
        center: false,
        dots: true,
        loop: true,
        margin: 25,
        nav : true,
        navText : [
            '<i class="fa fa-angle-right"></i>',
            '<i class="fa fa-angle-left"></i>'
        ],
        responsiveClass: true,
        responsive: {
            0:{
                items:1
            },
            576:{
                items:1
            },
            768:{
                items:1
            },
            992:{
                items:2
            },
            1200:{
                items:2
            }
        }
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 5,
        time: 2000
    });


   // Back to top button
   $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });
    
    // Meesho Dropdown Functionality
    $(document).ready(function() {
        // Handle window resize to adjust dropdown behavior
        $(window).resize(function() {
            if ($(window).width() >= 992) {
                $('.mobile-dropdown-overlay').hide();
                $('.mobile-dropdown-sidebar').removeClass('open');
            }
        });
        
        // Close dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.meesho-dropdown').length && $(window).width() >= 992) {
                $('.meesho-dropdown .dropdown-menu').css({
                    'visibility': 'hidden',
                    'opacity': '0',
                    'transform': 'translateY(10px)'
                });
            }
        });
        
        // Handle dropdown hover effect
        $('.meesho-dropdown').hover(
            function() {
                if ($(window).width() >= 992) {
                    $(this).find('.dropdown-menu').css({
                        'visibility': 'visible',
                        'opacity': '1',
                        'transform': 'translateY(0)'
                    });
                    
                    // Adjust dropdown positioning
                    var $dropdownMenu = $(this).find('.dropdown-menu');
                    var viewportWidth = $(window).width();
                    var dropdownOffset = $(this).offset();
                    var dropdownWidth = $(this).outerWidth();
                    var menuWidth = $dropdownMenu.outerWidth();
                    
                    // Reset positioning
                    $dropdownMenu.css({
                        'left': '0',
                        'right': '0'
                    });
                    
                    // Get actual menu dimensions after reset
                    var menuRect = $dropdownMenu[0].getBoundingClientRect();
                    
                    // Adjust if dropdown goes beyond viewport
                    if (menuRect.right > viewportWidth) {
                        var overflow = menuRect.right - viewportWidth;
                        $dropdownMenu.css({
                            'left': -overflow + 'px',
                            'right': 'auto'
                        });
                    }
                    
                    // Adjust if dropdown goes beyond left edge
                    if (menuRect.left < 0) {
                        $dropdownMenu.css({
                            'left': '0',
                            'right': 'auto'
                        });
                    }
                }
            },
            function() {
                if ($(window).width() >= 992) {
                    $(this).find('.dropdown-menu').css({
                        'visibility': 'hidden',
                        'opacity': '0',
                        'transform': 'translateY(10px)'
                    });
                }
            }
        );
        
        // Set active class on navigation items based on current page
        function setActiveNavigation() {
            var currentPage = window.location.pathname.split('/').pop();
            
            // Remove active class from all navigation links
            $('.navbar-nav .nav-link').removeClass('active');
            
            // Add active class to the current page link
            if (currentPage === '' || currentPage === 'index.php') {
                $('.navbar-nav .nav-link[href="index.php"]').addClass('active');
            } else {
                $('.navbar-nav .nav-link[href="' + currentPage + '"]').addClass('active');
            }
        }
        
        // Call the function on page load
        setActiveNavigation();
    });

})(jQuery);