<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <!-- Loading Screen -->
    <div class="loader" id="loader">
        <div class="loader-circle"></div>
    </div>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Header -->
    <header id="header">
        <div class="container">
            <nav>
                <?php
                if (function_exists('the_custom_logo')) {
                    the_custom_logo();
                } else {
                    ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/logo.png" alt="<?php bloginfo('name'); ?>">
                        <?php bloginfo('name'); ?>
                    </a>
                    <?php
                }
                ?>
                
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id' => 'navLinks',
                    'menu_class' => 'nav-links',
                    'container' => false,
                    'fallback_cb' => 'awario_digital_fallback_menu',
                ));
                ?>
                
                <div class="menu-toggle" id="menuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <?php
    // Fallback menu function
    function awario_digital_fallback_menu() {
        echo '<ul id="navLinks" class="nav-links">';
        echo '<li><a href="' . esc_url(home_url('/')) . '">' . __('Home', 'awario-digital') . '</a></li>';
        echo '<li><a href="#skills">' . __('Skills', 'awario-digital') . '</a></li>';
        echo '<li><a href="#experience">' . __('Experience', 'awario-digital') . '</a></li>';
        echo '<li><a href="#projects">' . __('Projects', 'awario-digital') . '</a></li>';
        echo '<li><a href="#testimonials">' . __('Testimonials', 'awario-digital') . '</a></li>';
        echo '<li><a href="#faq">' . __('FAQ', 'awario-digital') . '</a></li>';
        echo '<li><a href="#contact">' . __('Contact', 'awario-digital') . '</a></li>';
        echo '</ul>';
    }
    ?>