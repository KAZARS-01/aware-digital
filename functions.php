<?php
/**
 * Awario Digital Theme Functions
 */

// Theme Setup
function awario_digital_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Title tag support
    add_theme_support('title-tag');
    
    // Post thumbnails
    add_theme_support('post-thumbnails');
    
    // Register nav menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'awario-digital'),
        'footer' => __('Footer Menu', 'awario-digital'),
    ));
    
    // HTML5 semantic markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Post formats
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
        'gallery',
        'status',
        'audio',
        'chat',
    ));
    
    // Custom background
    add_theme_support('custom-background', array(
        'default-color' => '000000',
        'default-image' => '',
    ));
    
    // Custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));
    
    // Gutenberg support
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
}
add_action('after_setup_theme', 'awario_digital_setup');

// Enqueue scripts and styles
function awario_digital_scripts() {
    // Main stylesheet
    wp_enqueue_style('awario-digital-style', get_stylesheet_uri());
    
    // Google Fonts
    wp_enqueue_style('awario-digital-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap', array(), null);
    
    // Font Awesome
    wp_enqueue_style('awario-digital-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Custom JavaScript
    wp_enqueue_script('awario-digital-script', get_template_directory_uri() . '/js/custom.js', array('jquery'), '1.0.0', true);
    
    // Localize script
    wp_localize_script('awario-digital-script', 'awarioDigital', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('awario_digital_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'awario_digital_scripts');

// Register widget areas
function awario_digital_widgets_init() {
    register_sidebar(array(
        'name'          => __('Primary Sidebar', 'awario-digital'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'awario-digital'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widgets', 'awario-digital'),
        'id'            => 'footer-widgets',
        'description'   => __('Add widgets here to appear in your footer.', 'awario-digital'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'awario_digital_widgets_init');

// Custom post types
function awario_digital_post_types() {
    // Projects Post Type
    register_post_type('project', array(
        'labels' => array(
            'name' => __('Projects', 'awario-digital'),
            'singular_name' => __('Project', 'awario-digital'),
            'add_new' => __('Add New', 'awario-digital'),
            'add_new_item' => __('Add New Project', 'awario-digital'),
            'edit_item' => __('Edit Project', 'awario-digital'),
            'new_item' => __('New Project', 'awario-digital'),
            'view_item' => __('View Project', 'awario-digital'),
            'search_items' => __('Search Projects', 'awario-digital'),
            'not_found' => __('No projects found', 'awario-digital'),
            'not_found_in_trash' => __('No projects found in Trash', 'awario-digital'),
            'parent_item_colon' => __('Parent Project:', 'awario-digital'),
            'menu_name' => __('Projects', 'awario-digital'),
        ),
        'public' => true,
        'has_archive' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'projects'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions'),
    ));
    
    // Skills Post Type
    register_post_type('skill', array(
        'labels' => array(
            'name' => __('Skills', 'awario-digital'),
            'singular_name' => __('Skill', 'awario-digital'),
            'add_new' => __('Add New', 'awario-digital'),
            'add_new_item' => __('Add New Skill', 'awario-digital'),
            'edit_item' => __('Edit Skill', 'awario-digital'),
            'new_item' => __('New Skill', 'awario-digital'),
            'view_item' => __('View Skill', 'awario-digital'),
            'search_items' => __('Search Skills', 'awario-digital'),
            'not_found' => __('No skills found', 'awario-digital'),
            'not_found_in_trash' => __('No skills found in Trash', 'awario-digital'),
            'parent_item_colon' => __('Parent Skill:', 'awario-digital'),
            'menu_name' => __('Skills', 'awario-digital'),
        ),
        'public' => true,
        'has_archive' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'skills'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-star-filled',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
    ));
    
    // Testimonials Post Type
    register_post_type('testimonial', array(
        'labels' => array(
            'name' => __('Testimonials', 'awario-digital'),
            'singular_name' => __('Testimonial', 'awario-digital'),
            'add_new' => __('Add New', 'awario-digital'),
            'add_new_item' => __('Add New Testimonial', 'awario-digital'),
            'edit_item' => __('Edit Testimonial', 'awario-digital'),
            'new_item' => __('New Testimonial', 'awario-digital'),
            'view_item' => __('View Testimonial', 'awario-digital'),
            'search_items' => __('Search Testimonials', 'awario-digital'),
            'not_found' => __('No testimonials found', 'awario-digital'),
            'not_found_in_trash' => __('No testimonials found in Trash', 'awario-digital'),
            'parent_item_colon' => __('Parent Testimonial:', 'awario-digital'),
            'menu_name' => __('Testimonials', 'awario-digital'),
        ),
        'public' => true,
        'has_archive' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'testimonials'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 22,
        'menu_icon' => 'dashicons-format-quote',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
    ));
}
add_action('init', 'awario_digital_post_types');

// Custom meta boxes
function awario_digital_meta_boxes() {
    // Project Details Meta Box
    add_meta_box(
        'project_details',
        __('Project Details', 'awario-digital'),
        'awario_digital_project_details_callback',
        'project',
        'normal',
        'high'
    );
    
    // Testimonial Details Meta Box
    add_meta_box(
        'testimonial_details',
        __('Testimonial Details', 'awario-digital'),
        'awario_digital_testimonial_details_callback',
        'testimonial',
        'normal',
        'high'
    );
    
    // Skill Icon Meta Box
    add_meta_box(
        'skill_icon',
        __('Skill Icon', 'awario-digital'),
        'awario_digital_skill_icon_callback',
        'skill',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'awario_digital_meta_boxes');

// Project details callback
function awario_digital_project_details_callback($post) {
    wp_nonce_field('awario_digital_save_project_details', 'project_details_nonce');
    
    $client_name = get_post_meta($post->ID, '_client_name', true);
    $project_url = get_post_meta($post->ID, '_project_url', true);
    $technologies = get_post_meta($post->ID, '_technologies', true);
    $gallery_images = get_post_meta($post->ID, '_gallery_images', true);
    
    echo '<div class="form-field">';
    echo '<label for="client_name">' . __('Client Name', 'awario-digital') . '</label>';
    echo '<input type="text" id="client_name" name="client_name" value="' . esc_attr($client_name) . '" class="widefat">';
    echo '</div>';
    
    echo '<div class="form-field">';
    echo '<label for="project_url">' . __('Project URL', 'awario-digital') . '</label>';
    echo '<input type="url" id="project_url" name="project_url" value="' . esc_attr($project_url) . '" class="widefat">';
    echo '</div>';
    
    echo '<div class="form-field">';
    echo '<label for="technologies">' . __('Technologies (comma separated)', 'awario-digital') . '</label>';
    echo '<input type="text" id="technologies" name="technologies" value="' . esc_attr($technologies) . '" class="widefat">';
    echo '</div>';
    
    echo '<div class="form-field">';
    echo '<label for="gallery_images">' . __('Gallery Images (comma separated URLs)', 'awario-digital') . '</label>';
    echo '<textarea id="gallery_images" name="gallery_images" class="widefat" rows="4">' . esc_textarea($gallery_images) . '</textarea>';
    echo '</div>';
}

// Testimonial details callback
function awario_digital_testimonial_details_callback($post) {
    wp_nonce_field('awario_digital_save_testimonial_details', 'testimonial_details_nonce');
    
    $author_name = get_post_meta($post->ID, '_author_name', true);
    $author_title = get_post_meta($post->ID, '_author_title', true);
    $author_company = get_post_meta($post->ID, '_author_company', true);
    $rating = get_post_meta($post->ID, '_rating', true);
    
    echo '<div class="form-field">';
    echo '<label for="author_name">' . __('Author Name', 'awario-digital') . '</label>';
    echo '<input type="text" id="author_name" name="author_name" value="' . esc_attr($author_name) . '" class="widefat">';
    echo '</div>';
    
    echo '<div class="form-field">';
    echo '<label for="author_title">' . __('Author Title', 'awario-digital') . '</label>';
    echo '<input type="text" id="author_title" name="author_title" value="' . esc_attr($author_title) . '" class="widefat">';
    echo '</div>';
    
    echo '<div class="form-field">';
    echo '<label for="author_company">' . __('Author Company', 'awario-digital') . '</label>';
    echo '<input type="text" id="author_company" name="author_company" value="' . esc_attr($author_company) . '" class="widefat">';
    echo '</div>';
    
    echo '<div class="form-field">';
    echo '<label for="rating">' . __('Rating (1-5)', 'awario-digital') . '</label>';
    echo '<select id="rating" name="rating" class="widefat">';
    for ($i = 1; $i <= 5; $i++) {
        echo '<option value="' . $i . '" ' . selected($rating, $i, false) . '>' . $i . '</option>';
    }
    echo '</select>';
    echo '</div>';
}

// Skill icon callback
function awario_digital_skill_icon_callback($post) {
    wp_nonce_field('awario_digital_save_skill_icon', 'skill_icon_nonce');
    
    $icon_class = get_post_meta($post->ID, '_icon_class', true);
    
    echo '<div class="form-field">';
    echo '<label for="icon_class">' . __('Font Awesome Icon Class', 'awario-digital') . '</label>';
    echo '<input type="text" id="icon_class" name="icon_class" value="' . esc_attr($icon_class) . '" class="widefat">';
    echo '<p class="description">' . __('Enter Font Awesome icon class (e.g., "fas fa-code")', 'awario-digital') . '</p>';
    echo '</div>';
}

// Save meta box data
function awario_digital_save_meta_data($post_id) {
    // Save project details
    if (isset($_POST['project_details_nonce']) && wp_verify_nonce($_POST['project_details_nonce'], 'awario_digital_save_project_details')) {
        update_post_meta($post_id, '_client_name', sanitize_text_field($_POST['client_name']));
        update_post_meta($post_id, '_project_url', esc_url_raw($_POST['project_url']));
        update_post_meta($post_id, '_technologies', sanitize_text_field($_POST['technologies']));
        update_post_meta($post_id, '_gallery_images', sanitize_textarea_field($_POST['gallery_images']));
    }
    
    // Save testimonial details
    if (isset($_POST['testimonial_details_nonce']) && wp_verify_nonce($_POST['testimonial_details_nonce'], 'awario_digital_save_testimonial_details')) {
        update_post_meta($post_id, '_author_name', sanitize_text_field($_POST['author_name']));
        update_post_meta($post_id, '_author_title', sanitize_text_field($_POST['author_title']));
        update_post_meta($post_id, '_author_company', sanitize_text_field($_POST['author_company']));
        update_post_meta($post_id, '_rating', intval($_POST['rating']));
    }
    
    // Save skill icon
    if (isset($_POST['skill_icon_nonce']) && wp_verify_nonce($_POST['skill_icon_nonce'], 'awario_digital_save_skill_icon')) {
        update_post_meta($post_id, '_icon_class', sanitize_text_field($_POST['icon_class']));
    }
}
add_action('save_post', 'awario_digital_save_meta_data');

// AJAX contact form handler
function awario_digital_contact_form() {
    check_ajax_referer('awario_digital_nonce', 'nonce');
    
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);
    
    $to = get_option('admin_email');
    $headers = array('Content-Type: text/html; charset=UTF-8', 'From: ' . $name . ' <' . $email . '>');
    
    $body = '<h2>' . __('New Contact Form Submission', 'awario-digital') . '</h2>';
    $body .= '<p><strong>' . __('Name:', 'awario-digital') . '</strong> ' . $name . '</p>';
    $body .= '<p><strong>' . __('Email:', 'awario-digital') . '</strong> ' . $email . '</p>';
    $body .= '<p><strong>' . __('Subject:', 'awario-digital') . '</strong> ' . $subject . '</p>';
    $body .= '<p><strong>' . __('Message:', 'awario-digital') . '</strong></p>';
    $body .= '<p>' . nl2br($message) . '</p>';
    
    if (wp_mail($to, $subject, $body, $headers)) {
        wp_send_json_success(array('message' => __('Message sent successfully!', 'awario-digital')));
    } else {
        wp_send_json_error(array('message' => __('Failed to send message. Please try again.', 'awario-digital')));
    }
}
add_action('wp_ajax_awario_digital_contact_form', 'awario_digital_contact_form');
add_action('wp_ajax_nopriv_awario_digital_contact_form', 'awario_digital_contact_form');

// Breadcrumb function
function awario_digital_breadcrumbs() {
    if (is_front_page()) return;
    
    echo '<div class="breadcrumb">';
    echo '<a href="' . home_url() . '">' . __('Home', 'awario-digital') . '</a>';
    echo '<span class="breadcrumb-separator">/</span>';
    
    if (is_category() || is_single()) {
        the_category(' <span class="breadcrumb-separator">/</span> ');
        if (is_single()) {
            echo ' <span class="breadcrumb-separator">/</span> ';
            the_title();
        }
    } elseif (is_page()) {
        echo the_title();
    } elseif (is_search()) {
        echo __('Search Results for: ', 'awario-digital') . get_search_query();
    } elseif (is_404()) {
        echo __('404 - Page Not Found', 'awario-digital');
    }
    
    echo '</div>';
}

// Excerpt length
function awario_digital_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'awario_digital_excerpt_length');

// Excerpt more
function awario_digital_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'awario_digital_excerpt_more');

// Add image sizes
function awario_digital_image_sizes() {
    add_image_size('project-thumb', 380, 345, true);
    add_image_size('project-large', 800, 600, true);
    add_image_size('testimonial-thumb', 60, 60, true);
}
add_action('after_setup_theme', 'awario_digital_image_sizes');

// Add custom body classes
function awario_digital_body_classes($classes) {
    // Adds a class of hfeed to non-singular pages.
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }
    
    // Adds a class of no-sidebar when there is no sidebar present.
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }
    
    return $classes;
}
add_filter('body_class', 'awario_digital_body_classes');

// Add custom post classes
function awario_digital_post_classes($classes, $class, $post_id) {
    $post = get_post($post_id);
    
    // Add class for post format
    if (has_post_format($post_id)) {
        $classes[] = 'format-' . get_post_format($post_id);
    }
    
    // Add class for presence of thumbnail
    if (has_post_thumbnail($post_id)) {
        $classes[] = 'has-post-thumbnail';
    } else {
        $classes[] = 'no-post-thumbnail';
    }
    
    return $classes;
}
add_filter('post_class', 'awario_digital_post_classes', 10, 3);

// Custom excerpt more link
function awario_digital_excerpt_more_link($more) {
    return ' <a class="read-more" href="' . get_permalink() . '">' . __('Read More', 'awario-digital') . '</a>';
}
add_filter('excerpt_more', 'awario_digital_excerpt_more_link');

// Theme activation
function awario_digital_activation() {
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'awario_digital_activation');

// Theme deactivation
function awario_digital_deactivation() {
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'awario_digital_deactivation');
// Customizer options for editable content
function awario_digital_customize_register($wp_customize) {
    // Hero Section
    $wp_customize->add_section('hero_section', array(
        'title' => __('Hero Section', 'awario-digital'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('hero_title', array(
        'default' => __('Transforming Ideas Into Digital Reality', 'awario-digital'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control('hero_title', array(
        'label' => __('Hero Title', 'awario-digital'),
        'section' => 'hero_section',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('hero_subtitle', array(
        'default' => __('Creative Digital Solutions', 'awario-digital'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label' => __('Hero Subtitle', 'awario-digital'),
        'section' => 'hero_section',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('hero_description', array(
        'default' => __('We specialize in creating innovative digital experiences that captivate audiences and drive results for businesses of all sizes.', 'awario-digital'),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control('hero_description', array(
        'label' => __('Hero Description', 'awario-digital'),
        'section' => 'hero_section',
        'type' => 'textarea',
    ));
    
    $wp_customize->add_setting('hero_image', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_image', array(
        'label' => __('Hero Image', 'awario-digital'),
        'section' => 'hero_section',
        'settings' => 'hero_image',
    )));
    
    // Contact Information
    $wp_customize->add_section('contact_info', array(
        'title' => __('Contact Information', 'awario-digital'),
        'priority' => 35,
    ));
    
    $wp_customize->add_setting('contact_email', array(
        'default' => 'hello@awariodigital.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label' => __('Contact Email', 'awario-digital'),
        'section' => 'contact_info',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('contact_phone', array(
        'default' => '+1 (555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_phone', array(
        'label' => __('Contact Phone', 'awario-digital'),
        'section' => 'contact_info',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('contact_address', array(
        'default' => 'San Francisco, CA 94102',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_address', array(
        'label' => __('Contact Address', 'awario-digital'),
        'section' => 'contact_info',
        'type' => 'text',
    ));
    
    // Additional Options
    $wp_customize->add_section('additional_options', array(
        'title' => __('Additional Options', 'awario-digital'),
        'priority' => 45,
    ));
    
    $wp_customize->add_setting('show_experience_section', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('show_experience_section', array(
        'label' => __('Show Experience Section', 'awario-digital'),
        'section' => 'additional_options',
        'type' => 'checkbox',
    ));
    
    $wp_customize->add_setting('show_faq_section', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('show_faq_section', array(
        'label' => __('Show FAQ Section', 'awario-digital'),
        'section' => 'additional_options',
        'type' => 'checkbox',
    ));
}
add_action('customize_register', 'awario_digital_customize_register');

// AJAX handler for project details
function awario_digital_get_project_details() {
    check_ajax_referer('awario_digital_nonce', 'nonce');
    
    $project_id = intval($_POST['project_id']);
    $project = get_post($project_id);
    
    if (!$project || $project->post_type !== 'project') {
        wp_send_json_error(array('message' => __('Project not found', 'awario-digital')));
    }
    
    $client_name = get_post_meta($project_id, '_client_name', true);
    $project_url = get_post_meta($project_id, '_project_url', true);
    $technologies = get_post_meta($project_id, '_technologies', true);
    $gallery_images = get_post_meta($project_id, '_gallery_images', true);
    
    // Process gallery images
    $gallery_array = array();
    if ($gallery_images) {
        $gallery_urls = explode(',', $gallery_images);
        foreach ($gallery_urls as $url) {
            if (trim($url)) {
                $gallery_array[] = trim($url);
            }
        }
    }
    
    // If no gallery images, use featured image
    if (empty($gallery_array) && has_post_thumbnail($project_id)) {
        $gallery_array[] = get_the_post_thumbnail_url($project_id, 'large');
    }
    
    // Process technologies
    $tech_array = array();
    if ($technologies) {
        $tech_array = explode(',', $technologies);
        $tech_array = array_map('trim', $tech_array);
    }
    
    wp_send_json_success(array(
        'title' => get_the_title($project),
        'content' => get_the_content($project),
        'featured_image' => get_the_post_thumbnail_url($project_id, 'large'),
        'gallery_images' => $gallery_array,
        'technologies' => $tech_array,
        'client_name' => $client_name,
        'project_url' => $project_url
    ));
}
add_action('wp_ajax_get_project_details', 'awario_digital_get_project_details');
add_action('wp_ajax_nopriv_get_project_details', 'awario_digital_get_project_details');