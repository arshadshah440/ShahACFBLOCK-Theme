/**
 * Help Section Block JavaScript
 * Provides interactive functionality for the help section block
 */

(function($) {
    'use strict';

    /**
     * Initialize Help Section functionality
     */
    function initHelpSection() {
        // Add hover effects to help cards
        $('.help-card').on('mouseenter', function() {
            $(this).addClass('hovered');
        }).on('mouseleave', function() {
            $(this).removeClass('hovered');
        });

        // Add click functionality to help cards
        $('.help-card').on('click', function(e) {
            // Don't trigger if clicking on the link button
            if ($(e.target).closest('.help-card-link').length) {
                return;
            }
            
            // Find the card link and trigger it
            var $link = $(this).find('.help-card-link');
            if ($link.length && $link.attr('href')) {
                window.open($link.attr('href'), '_blank');
            }
        });

        // Add smooth scrolling for anchor links
        $('.help-cta-button[href^="#"]').on('click', function(e) {
            e.preventDefault();
            var target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 800);
            }
        });

        // Add loading animation
        $('.help-section').addClass('help-loaded');
    }

    /**
     * Handle window resize events
     */
    function handleResize() {
        // Add any responsive adjustments here if needed
        var windowWidth = $(window).width();
        
        if (windowWidth <= 768) {
            $('.help-section').addClass('mobile-view');
        } else {
            $('.help-section').removeClass('mobile-view');
        }
    }

    // Initialize when document is ready
    $(document).ready(function() {
        initHelpSection();
        handleResize();
    });

    // Handle window resize
    $(window).on('resize', function() {
        handleResize();
    });

    // Enhanced editor preview functionality
    if (typeof wp !== 'undefined' && wp.data && wp.data.subscribe) {
        wp.data.subscribe(function() {
            var editor = wp.data.select('core/block-editor');
            if (editor) {
                setTimeout(function() {
                    $('.help-section.editor-preview').addClass('updated');
                    setTimeout(function() {
                        $('.help-section.editor-preview').removeClass('updated');
                    }, 300);
                }, 100);
            }
        });
    }

})(jQuery);
