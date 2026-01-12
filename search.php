<?php

$default_page_featured_image = get_field('default_page_featured_image', 'option');
$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');

if (!$featured_image && $default_page_featured_image) {
  $featured_image = $default_page_featured_image['url'];
}
get_header(); ?>

<main id="main" class="site-main" role="main">

  <div class="page-content">
    <div class="container mx-auto px-4 py-8 lg:py-16 flex flex-col lg:flex-row gap-8 relative">
      <div class="content w-full lg:w-3/4">



        <div class="border-b border-secondary-gray-3 pb-4">
          <h1 class="h2">
            <?php
            $search_query = get_search_query();
            $current_page = max(1, get_query_var('paged'));
            $posts_per_page = get_option('posts_per_page');
            $start = ($current_page - 1) * $posts_per_page + 1;
            $end = min($start + $wp_query->post_count - 1, $wp_query->found_posts);
            if ($search_query) {
              printf(__('Search results for: "%s"'), esc_html($search_query));
            } else {
              _e('Search results');
            }
            ?>
          </h1>
          <p class="text-gray-600">
            <?php printf(__('Showing %d - %d out of %d results found'), $start, $end, $wp_query->found_posts); ?>
          </p>
        </div>

        <?php if (have_posts()) : ?>
          <div class=" search-results-info mb-6">

          </div>

          <div class="posts-list flex flex-col gap-4">
            <?php while (have_posts()) : the_post();
              $categories = get_the_category();
              $excerpt = get_the_excerpt();
              $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
              $post_type = get_post_type();
              $post_type_object = get_post_type_object($post_type);
            ?>
              <article id="post-<?php the_ID(); ?>" <?php post_class('search-result py-4 border-b border-secondary-gray-3'); ?>>
                <h3 class="h4 font-semibold mb-2"><?php the_title(); ?></h3>
                <div class="entry-summary">
                  <?php echo wp_trim_words($excerpt, 30); ?>
                </div>
                <a href="<?php the_permalink(); ?>" class="read-more btn btn--secondary btn--small mt-3">Read More</a>
              </article>
            <?php endwhile; ?>
          </div>

          <div class="pagination mt-8">
            <?php
            echo paginate_links();
            ?>
          </div>

        <?php else : ?>
          <div class="no-results text-center py-12">
            <h2 class="text-xl font-semibold mb-4"><?php _e('No results found'); ?></h2>
            <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
              <div class="flex gap-2">
                <input
                  type="search"
                  class="search-field flex-1 px-4 py-2 border border-gray-300 rounded"
                  placeholder="<?php echo esc_attr_x('Search...', 'placeholder'); ?>"
                  value="<?php echo get_search_query(); ?>"
                  name="s" />
                <button type="submit" class="search-submit bg-brand-accent text-white px-6 py-2 rounded hover:opacity-90">
                  <?php echo _x('Search', 'submit button'); ?>
                </button>
              </div>
            </form>
          </div>
        <?php endif; ?>
      </div>

      <div class="sidebar w-full lg:w-1/4 sticky top-2">
        <?php if (is_active_sidebar('search-sidebar')) : ?>
          <?php dynamic_sidebar('search-sidebar'); ?>
        <?php else: ?>
          <?php dynamic_sidebar('right-sidebar'); ?>
        <?php endif; ?>
      </div>
    </div>

    <?php if (is_active_sidebar('search-footer-sidebar')) : ?>
      <?php dynamic_sidebar('search-footer-sidebar'); ?>
    <?php elseif (is_active_sidebar('right-sidebar-footer')) : ?>
      <?php dynamic_sidebar('right-sidebar-footer'); ?>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>