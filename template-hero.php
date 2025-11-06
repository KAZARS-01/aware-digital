<?php
/**
 * Template Name: Hero Section
 *
 * @package Awario_Digital
 */

get_header(); ?>

<div class="container">
    <main id="primary" class="site-main">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="entry-content">
                <?php
                the_content();
                ?>
            </div>
        </article>
    </main>
</div>

<?php
get_footer();