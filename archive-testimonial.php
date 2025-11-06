<?php
/**
 * Template for displaying testimonial archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Awario_Digital
 */

get_header(); ?>

<div class="container">
    <?php awario_digital_breadcrumbs(); ?>
    
    <header class="page-header">
        <?php
        the_archive_title('<h1 class="page-title">', '</h1>');
        the_archive_description('<div class="archive-description">', '</div>');
        ?>
    </header>
    
    <main id="primary" class="site-main">
        <?php if (have_posts()) : ?>
            <div class="testimonials-grid">
                <?php
                while (have_posts()) :
                    the_post();
                    $author_name = get_post_meta(get_the_ID(), '_author_name', true);
                    $author_title = get_post_meta(get_the_ID(), '_author_title', true);
                    $author_company = get_post_meta(get_the_ID(), '_author_company', true);
                    $rating = get_post_meta(get_the_ID(), '_rating', true);
                    ?>
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <?php if ($rating) : ?>
                                <div class="testimonial-rating">
                                    <?php for ($i = 1; $i <= 5; $i++) : ?>
                                        <i class="fas fa-star <?php echo $i <= $rating ? 'active' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                            <div class="testimonial-text">
                                <?php the_content(); ?>
                            </div>
                        </div>
                        <div class="testimonial-author">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="author-avatar">
                                    <?php the_post_thumbnail('testimonial-thumb'); ?>
                                </div>
                            <?php endif; ?>
                            <div class="author-info">
                                <h4><?php echo esc_html($author_name); ?></h4>
                                <p><?php echo esc_html($author_title); ?>, <?php echo esc_html($author_company); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
                ?>
            </div>
            
            <?php
            the_posts_pagination(array(
                'mid_size'           => 2,
                'prev_text'          => __('&laquo; Previous', 'awario-digital'),
                'next_text'          => __('Next &raquo;', 'awario-digital'),
                'screen_reader_text' => __('Posts navigation', 'awario-digital'),
                'aria_label'         => __('Testimonials', 'awario-digital'),
                'class'              => 'pagination',
            ));
            ?>
            
        <?php else : ?>
            <div class="no-testimonials">
                <h2><?php _e('No Testimonials Found', 'awario-digital'); ?></h2>
                <p><?php _e('Sorry, no testimonials matched your criteria.', 'awario-digital'); ?></p>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php
get_footer();