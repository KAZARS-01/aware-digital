<?php get_header(); ?>

<div class="container">
    <?php awario_digital_breadcrumbs(); ?>
    
    <main id="primary" class="site-main">
        <?php
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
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
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'awario-digital'),
                        'after'  => '</div>',
                    ));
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
            // If comments are open or we have at least one comment, load up the comment template.
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            
            // Previous/next post navigation.
            the_post_navigation(array(
                'next_text' => '<span class="meta-nav" aria-hidden="true">' . __('Next', 'awario-digital') . '</span> ' .
                    '<span class="screen-reader-text">' . __('Next post:', 'awario-digital') . '</span> ' .
                    '<span class="post-title">%title</span>',
                'prev_text' => '<span class="meta-nav" aria-hidden="true">' . __('Previous', 'awario-digital') . '</span> ' .
                    '<span class="screen-reader-text">' . __('Previous post:', 'awario-digital') . '</span> ' .
                    '<span class="post-title">%title</span>',
            ));
            ?>
            
        <?php endwhile; // End of the loop. ?>
    </main>
</div>

<?php get_footer(); ?>