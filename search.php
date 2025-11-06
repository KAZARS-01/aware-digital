<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Awario_Digital
 */

get_header(); ?>

<div class="container">
    <?php awario_digital_breadcrumbs(); ?>
    
    <main id="primary" class="site-main">
        <header class="page-header">
            <h1 class="page-title">
                <?php
                /* translators: %s: search query. */
                printf(
                    esc_html__('Search Results for: %s', 'awario-digital'),
                    '<span>' . get_search_query() . '</span>'
                );
                ?>
            </h1>
        </header>
        
        <?php if (have_posts()) : ?>
            <div class="search-results-count">
                <?php
                global $wp_query;
                $found_posts = $wp_query->found_posts;
                printf(
                    esc_html(_n(
                        'We found %d result for your search.',
                        'We found %d results for your search.',
                        $found_posts,
                        'awario-digital'
                    )),
                    $found_posts
                );
                ?>
            </div>
            
            <?php
            // Start the Loop
            while (have_posts()) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('search-result'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <header class="entry-header">
                        <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>'); ?>
                    </header>
                    
                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div>
                    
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
            ?>
            <div class="no-search-results">
                <h2><?php _e('Nothing Found', 'awario-digital'); ?></h2>
                <p><?php _e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'awario-digital'); ?></p>
                <?php get_search_form(); ?>
            </div>
            <?php
        endif;
        ?>
    </main>
    
    <?php get_sidebar(); ?>
</div>

<?php
get_footer();