<?php
/**
 * Template for displaying single project posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Awario_Digital
 */

get_header(); ?>

<div class="container">
    <?php awario_digital_breadcrumbs(); ?>
    
    <main id="primary" class="site-main">
        <?php
        while (have_posts()) :
            the_post();
            
            $client_name = get_post_meta(get_the_ID(), '_client_name', true);
            $project_url = get_post_meta(get_the_ID(), '_project_url', true);
            $technologies = get_post_meta(get_the_ID(), '_technologies', true);
            $gallery_images = get_post_meta(get_the_ID(), '_gallery_images', true);
            $project_date = get_post_meta(get_the_ID(), '_project_date', true);
            $project_status = get_post_meta(get_the_ID(), '_project_status', true);
            $tech_array = $technologies ? explode(',', $technologies) : array();
            ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-project'); ?>>
                <header class="project-header">
                    <h1 class="project-title"><?php the_title(); ?></h1>
                    <div class="project-meta">
                        <?php if ($client_name) : ?>
                            <span class="client-name"><i class="fas fa-building"></i> <?php echo esc_html($client_name); ?></span>
                        <?php endif; ?>
                        <?php if ($project_date) : ?>
                            <span class="project-date"><i class="fas fa-calendar"></i> <?php echo esc_html(date('F Y', strtotime($project_date))); ?></span>
                        <?php endif; ?>
                        <?php if ($project_status) : ?>
                            <span class="project-status status-<?php echo esc_attr($project_status); ?>">
                                <i class="fas fa-circle"></i> <?php echo esc_html(ucfirst(str_replace('-', ' ', $project_status))); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail() || $gallery_images) : ?>
                    <div class="project-gallery">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="featured-image">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($gallery_images) : ?>
                            <div class="gallery-images">
                                <?php
                                $gallery_urls = explode(',', $gallery_images);
                                foreach ($gallery_urls as $url) {
                                    if (trim($url)) {
                                        echo '<div class="gallery-item"><img src="' . esc_url(trim($url)) . '" alt="' . esc_attr(get_the_title()) . '"></div>';
                                    }
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <div class="project-content">
                    <div class="project-description">
                        <?php the_content(); ?>
                    </div>
                    
                    <?php if (!empty($tech_array)) : ?>
                        <div class="project-technologies">
                            <h3><?php _e('Technologies Used', 'awario-digital'); ?></h3>
                            <div class="tech-tags">
                                <?php foreach ($tech_array as $tech) : ?>
                                    <span class="tag"><?php echo esc_html(trim($tech)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($project_url) : ?>
                        <div class="project-link">
                            <a href="<?php echo esc_url($project_url); ?>" target="_blank" class="btn btn-primary">
                                <i class="fas fa-external-link-alt"></i> <?php _e('Visit Live Project', 'awario-digital'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <footer class="project-footer">
                    <?php
                    // Project categories
                    $categories = get_the_terms(get_the_ID(), 'project_category');
                    if ($categories && !is_wp_error($categories)) {
                        echo '<div class="project-categories">';
                        echo '<h4>' . __('Categories', 'awario-digital') . '</h4>';
                        foreach ($categories as $category) {
                            echo '<a href="' . esc_url(get_term_link($category)) . '" class="category-link">' . esc_html($category->name) . '</a>';
                        }
                        echo '</div>';
                    }
                    
                    // Project tags
                    $tags = get_the_terms(get_the_ID(), 'project_tag');
                    if ($tags && !is_wp_error($tags)) {
                        echo '<div class="project-tags-list">';
                        echo '<h4>' . __('Tags', 'awario-digital') . '</h4>';
                        foreach ($tags as $tag) {
                            echo '<a href="' . esc_url(get_term_link($tag)) . '" class="tag-link">' . esc_html($tag->name) . '</a>';
                        }
                        echo '</div>';
                    }
                    ?>
                </footer>
            </article>
            
            <?php
            // Related projects
            $related_projects = new WP_Query(array(
                'post_type' => 'project',
                'posts_per_page' => 3,
                'post__not_in' => array(get_the_ID()),
                'orderby' => 'rand',
            ));
            
            if ($related_projects->have_posts()) :
                ?>
                <section class="related-projects">
                    <h3><?php _e('Related Projects', 'awario-digital'); ?></h3>
                    <div class="related-projects-grid">
                        <?php
                        while ($related_projects->have_posts()) :
                            $related_projects->the_post();
                            ?>
                            <div class="related-project">
                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="related-project-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('project-thumb'); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="related-project-content">
                                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                </div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </section>
                <?php
            endif;
            
            // If comments are open or we have at least one comment, load up the comment template.
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            
        endwhile; // End of the loop.
        ?>
    </main>
</div>

<?php
get_footer();