<?php
/**
 * Template for displaying 404 pages (Not Found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Awario_Digital
 */

get_header(); ?>

<div class="container">
    <main id="primary" class="site-main">
        <section class="error-404 not-found">
            <header class="page-header">
                <h1 class="page-title"><?php _e('Oops! That page can&rsquo;t be found.', 'awario-digital'); ?></h1>
            </header>
            
            <div class="page-content">
                <p><?php _e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'awario-digital'); ?></p>
                
                <?php get_search_form(); ?>
                
                <div class="widget widget_recent_entries">
                    <h2 class="widget-title"><?php _e('Most Recent Posts', 'awario-digital'); ?></h2>
                    <ul>
                        <?php
                        $recent_posts = wp_get_recent_posts(array(
                            'numberposts' => 5,
                            'post_status' => 'publish'
                        ));
                        foreach ($recent_posts as $post) :
                            setup_postdata($post);
                            ?>
                            <li>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                <span class="post-date"><?php echo get_the_date(); ?></span>
                            </li>
                            <?php
                        endforeach;
                        wp_reset_postdata();
                        ?>
                    </ul>
                </div>
                
                <div class="widget widget_categories">
                    <h2 class="widget-title"><?php _e('Categories', 'awario-digital'); ?></h2>
                    <ul>
                        <?php
                        wp_list_categories(array(
                            'orderby'    => 'count',
                            'order'      => 'DESC',
                            'show_count' => 1,
                            'title_li'   => '',
                        ));
                        ?>
                    </ul>
                </div>
                
                <div class="widget widget_archive">
                    <h2 class="widget-title"><?php _e('Archives', 'awario-digital'); ?></h2>
                    <ul>
                        <?php
                        wp_get_archives(array(
                            'type'            => 'monthly',
                            'format'          => 'html',
                            'show_post_count' => 1,
                        ));
                        ?>
                    </ul>
                </div>
            </div>
        </section>
    </main>
</div>

<?php
get_footer();