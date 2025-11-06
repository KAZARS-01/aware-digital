(function($) {
    // Theme Customizer enhancements for a better user experience.
    wp.customize('hero_title', function(value) {
        value.bind(function(newVal) {
            $('.hero-text h1').text(newVal);
        });
    });
    
    wp.customize('hero_subtitle', function(value) {
        value.bind(function(newVal) {
            $('.hero-text .subtitle').text(newVal);
        });
    });
    
    wp.customize('hero_description', function(value) {
        value.bind(function(newVal) {
            $('.hero-text p').text(newVal);
        });
    });
    
    wp.customize('hero_image', function(value) {
        value.bind(function(newVal) {
            if (newVal) {
                $('.hero-image img').attr('src', newVal);
            }
        });
    });
    
    wp.customize('contact_email', function(value) {
        value.bind(function(newVal) {
            $('.contact-item:has(.fa-envelope) span').text(newVal);
        });
    });
    
    wp.customize('contact_phone', function(value) {
        value.bind(function(newVal) {
            $('.contact-item:has(.fa-phone) span').text(newVal);
        });
    });
    
    wp.customize('contact_address', function(value) {
        value.bind(function(newVal) {
            $('.contact-item:has(.fa-map-marker-alt) span').text(newVal);
        });
    });
    
    wp.customize('whatsapp_number', function(value) {
        value.bind(function(newVal) {
            if (newVal) {
                $('.whatsapp-button').attr('href', 'https://wa.me/' + newVal);
            }
        });
    });
})(jQuery);