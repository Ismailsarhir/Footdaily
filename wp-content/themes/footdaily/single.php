<?php
get_header();
global $is_live_content;
$is_live_content = false;
?>
<?php do_action('before_page_content'); ?>
<section class="section">
    <main class="container-single">
        <?php if (function_exists('get_breadcrumb')) {
            get_breadcrumb('Footdaily');
        } ?>
        <?php if (have_posts()) : while (have_posts()) : the_post();
                $id = get_the_ID();

                // Infos basiques
                $title     = get_the_title();
                $content   = apply_filters('the_content', get_the_content());
                $excerpt   = get_the_excerpt();
                $date      = get_the_date();
                $author    = get_the_author();
                $permalink = get_permalink();
                $status    = get_post_status();
                $slug      = $post->post_name;

                // Catégories / Tags
                $categories = wp_get_post_terms($id, 'category', ['fields' => 'names']);
                $tags       = wp_get_post_terms($id, 'post_tag', ['fields' => 'names']);

                // Image à la une
                $featured = [];
                // Use appropriate size based on device
                $desktop_size = 'thumbnail_720_420'; // single desktop
                $mobile_size = 'thumbnail_380_210'; // single mobile
                $size = function_exists('core_wp_is_mobile') && core_wp_is_mobile() ? $mobile_size : $desktop_size;
                $featured_url = get_thumbnail_by_post($id, $size);
                if (!empty($featured_url)) {
                    $featured['large'] = $featured_url;
                }

        ?>

                <article id="post-<?php echo esc_attr($id); ?>" class="single-post">
                    <div class="post-category">
                        <?php
                        if (!empty($categories)) {
                            foreach ($categories as $cat) {
                                echo '<span class="category-item">' . esc_html($cat) . '</span> ';
                            }
                        } else {
                            echo '—';
                        }
                        ?>
                    </div>
                    <h1 class="post-title"><?php echo esc_html($title); ?></h1>
                    <p class="post-excerpt"><?php echo esc_html($excerpt); ?></p>


                    <div class="post-meta">
                        <span class="post-author">
                            <?php echo esc_html($author); ?>
                        </span>
                        <div class="post-data">
                            <span>
                                Published on
                                <?php
                                echo get_the_date('d/m/Y \a\t H:i');
                                ?>
                            </span> —
                            <span>
                                <?php
                                $content = get_post_field('post_content', get_the_ID());
                                $word_count = str_word_count(strip_tags($content));
                                $reading_time = ceil($word_count / 200);
                                echo esc_html($reading_time . ' min read');
                                ?>
                            </span>

                        </div>
                    </div>

                    <?php if (!empty($featured['large'])) : ?>
                        <img class="post-image" src="<?php echo esc_url($featured['large']); ?>" alt="">
                    <?php endif; ?>

                    <div class="post-content">
                        <?php echo wp_kses_post($content); ?>
                    </div>

                    <p class="post-tags">
                        <?php
                        if (!empty($tags)) {
                            // Add # before each tag
                            $tags_with_hash = array_map(function ($tag) {
                                return '#' . $tag;
                            }, $tags);

                            echo implode(' ', $tags_with_hash);
                        } else {
                            echo '—';
                        }
                        ?>
                    </p>
                </article>
        <?php endwhile;
        endif; ?>
    </main>
</section>
<?php
do_action('before_footer');
get_footer();
?>