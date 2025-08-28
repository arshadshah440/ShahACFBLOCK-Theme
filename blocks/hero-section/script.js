/**
 * Hero Section Block JavaScript
 * 
 * This file contains interactive functionality for the hero section block.
 */

(function($) {
    'use strict';

    // Initialize hero section functionality
    function initHeroSection() {
        // Add smooth scrolling for anchor links
        $('.hero-btn[href^="#"]').on('click', function(e) {
            e.preventDefault();
            
            var target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 1000);
            }
        });

        // Add parallax effect for background images (optional)
        if (window.innerWidth > 768) {
            $(window).on('scroll', function() {
                var scrolled = $(window).scrollTop();
                var heroSection = $('.hero-section');
                
                heroSection.each(function() {
                    var $this = $(this);
                    var speed = 0.5;
                    var yPos = -(scrolled * speed);
                    
                    $this.find('.hero-bg-image').css({
                        'transform': 'translateY(' + yPos + 'px)'
                    });
                });
            });
        }

        // Add loading animation
        $('.hero-section').each(function() {
            var $this = $(this);
            $this.addClass('hero-loaded');
        });
    }

    // Initialize when DOM is ready
    $(document).ready(function() {
        initHeroSection();
    });

    // Re-initialize on window resize
    $(window).on('resize', function() {
        initHeroSection();
    });

    // Enhanced editor preview functionality
    if (typeof wp !== 'undefined' && wp.data && wp.data.subscribe) {
        // Listen for ACF field changes in the editor
        wp.data.subscribe(function() {
            var editor = wp.data.select('core/block-editor');
            if (editor) {
                // Add a small delay to ensure ACF fields are updated
                setTimeout(function() {
                    $('.hero-section.editor-preview').addClass('updated');
                    setTimeout(function() {
                        $('.hero-section.editor-preview').removeClass('updated');
                    }, 300);
                }, 100);
            }
        });
    }

})(jQuery);
