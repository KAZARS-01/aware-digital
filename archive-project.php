<?php
/**
 * Template for displaying project archive pages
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
            <div class="projects-grid">
                <?php
                while (have_posts()) :
                    the_post();
                    $client_name = get_post_meta(get_the_ID(), '_client_name', true);
                    $technologies = get_post_meta(get_the_ID(), '_technologies', true);
                    $tech_array = $technologies ? explode(',', $technologies) : array();
                    ?>
                    <div class="project-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="project-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('project-thumb'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="project-content">
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <?php if ($client_name) : ?>
                                <p class="client-name"><?php echo esc_html($client_name); ?></p>
                            <?php endif; ?>
                            <p><?php the_excerpt(); ?></p>
                            <div class="project-tags">
                                <?php foreach ($tech_array as $tech) : ?>
                                    <span class="tag"><?php echo esc_html(trim($tech)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary"><?php _e('View Project', 'awario-digital'); ?></a>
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
                'aria_label'         => __('Projects', 'awario-digital'),
                'class'              => 'pagination',
            ));
            ?>
            
        <?php else : ?>
            <div class="no-projects">
                <h2><?php _e('No Projects Found', 'awario-digital'); ?></h2>
                <p><?php _e('Sorry, no projects matched your criteria.', 'awario-digital'); ?></p>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php
get_footer();