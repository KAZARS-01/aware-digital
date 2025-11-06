<?php
/**
 * Main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Awario_Digital
 */

get_header(); ?>

<div class="container">
    <?php if (is_home() && !is_front_page()) : ?>
        <div class="page-header">
            <h1 class="page-title"><?php single_post_title(); ?></h1>
        </div>
    <?php endif; ?>
    
    <main id="primary" class="site-main">
        <?php
        if (have_posts()) :
            if (is_home() && !is_front_page()) :
                ?>
                <header>
                    <h1 class="page-title"><?php single_post_title(); ?></h1>
                </header>
                <?php
            endif;

            // Start the Loop
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                <?php the_post_thumbnail('medium_large'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <header class="entry-header">
                        <?php
                        if (is_singular()) :
                            the_title('<h1 class="entry-title">', '</h1>');
                        else :
                            the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
                        endif;
                        ?>
                    </header>
                    
                    <div class="entry-meta">
                        <span class="posted-on">
                            <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                                <?php echo esc_html(get_the_date()); ?>
                            </time>
                        </span>
                        <span class="byline">
                            <?php echo esc_html__('By', 'awario-digital') . ' ' . get_the_author(); ?>
                        </span>
                    </div>
                    
                    <div class="entry-content">
                        <?php
                        the_excerpt();
                        ?>
                    </div>
                    
                    <footer class="entry-footer">
                        <?php
                        $categories_list = get_the_category_list(', ');
                        if ($categories_list) {
                            printf(
                                '<span class="cat-links">%1$s %2$s</span>',
                                esc_html__('Posted in', 'awario-digital'),
                                $categories_list
                            );
                        }
                        
                        $tags_list = get_the_tag_list('', ', ');
                        if ($tags_list) {
                            printf(
                                '<span class="tags-links">%1$s %2$s</span>',
                                esc_html__('Tagged', 'awario-digital'),
                                $tags_list
                            );
                        }
                        ?>
                    </footer>
                </article>
                <?php
            endwhile;

            // Previous/next page navigation.
            the_posts_pagination(array(
                'mid_size'           => 2,
                'prev_text'          => __('&laquo; Previous', 'awario-digital'),
                'next_text'          => __('Next &raquo;', 'awario-digital'),
                'screen_reader_text' => __('Posts navigation', 'awario-digital'),
                'aria_label'         => __('Posts', 'awario-digital'),
                'class'              => 'pagination',
            ));

        else :
            // If no content, include the "No posts found" template.
            get_template_part('template-parts/content', 'none');
        endif;
        ?>
    </main>
    
    <?php get_sidebar(); ?>
</div>

<?php
get_footer();