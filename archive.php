<?php

$default_page_featured_image = get_field('default_page_featured_image', 'option');
$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');

if (!$featured_image && $default_page_featured_image) {
  $featured_image = $default_page_featured_image['url'];
}
get_header(); ?>

<main id="main" class="site-main" role="main">

  <section class="pt-4 pb-10 bg-white border-b border-cameo-100">
    <div class="relative z-2 flex flex-col gap-8 container">
      <?php
      wp_reset_postdata();
      if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<div class="breadcrumbs text-xs">', '</div>');
      } ?>
      <div class="flex flex-col gap-4 max-w-4xl">
        <h1 class="text-center text-inherit font-semibold"><?php the_archive_title(); ?></h1>
      </div>
    </div>
  </section>

  <!-- <div class="py-20 bg-brand-accent">
    <div class="container text-center text-white">
      <h1 class="mb-2"><?php the_archive_title(); ?></h1>
      <?php if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<div class="breadcrumbs mb-4">', '</div>');
      } ?>
    </div>

  </div> -->
  <div class="page-content">
    <div class="container mx-auto px-4 py-8 lg:py-16 flex flex-col lg:flex-row gap-8 relative">
      <div class="content w-full lg:w-3/4">
        <?php if (is_active_sidebar('post-header-sidebar')) : ?>
          <?php dynamic_sidebar('post-header-sidebar'); ?>
        <?php endif; ?>
        <?php
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $args = array(
          'post_type' => 'post',
          'posts_per_page' => 10,
          'paged' => $paged
        );
        $blog_query = new WP_Query($args);
        ?>

        <?php if ($blog_query->have_posts()) : ?>
          <div class="posts-list flex flex-col gap-4">
            <?php while ($blog_query->have_posts()) : $blog_query->the_post();
              $categories = get_the_category();
              $excerpt = get_the_excerpt();
              $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
            ?>
              <article id="post-<?php the_ID(); ?>" <?php post_class('flex flex-col lg:flex-row gap-6'); ?>>
                <div class="post-thumbnail lg:w-84">
                  <a href="<?php the_permalink(); ?>">
                    <img class="h-full object-cover w-full" src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title(); ?>" />
                  </a>
                </div>
                <div class="post-content flex-1">
                  <header class="entry-header">
                    <?php the_title(sprintf('<h3 class="entry-title text-md font-semibold"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h3>'); ?>
                    <div class="flex entry-meta text-sm text-gray-600 mb-4 mt-2">
                      <span class="post-date mr-4"><?php echo get_the_date(); ?></span>
                      <a class="post-category link" href="<?php echo site_url('/category/' . $categories[0]->slug); ?>"><?php echo $categories[0]->name; ?></a>
                    </div>
                  </header>

                  <div class="entry-summary">
                    <?php echo wp_trim_words($excerpt, 30); ?>
                  </div>

                  <a href="<?php the_permalink(); ?>" class="read-more btn btn--secondary btn--small mt-3">Read More</a>
                </div>
              </article>
              <hr class="my-4 text-secondary-gray-3" />
            <?php endwhile; ?>
          </div>

          <div class="pagination">
            <?php
            echo paginate_links(array(
              'total' => $blog_query->max_num_pages,
              'current' => $paged,
              'prev_text' => __('&laquo; Previous'),
              'next_text' => __('Next &raquo;'),
            ));
            ?>
          </div>

          <?php wp_reset_postdata(); ?>

        <?php else : ?>
          <p><?php _e('Sorry, no posts matched your criteria.'); ?></p>
        <?php endif; ?>
      </div>
      <div class="sidebar w-full lg:w-1/4 sticky top-2">
        <?php if (is_active_sidebar('post-right-sidebar')) : ?>
          <?php dynamic_sidebar('post-right-sidebar'); ?>
        <?php else : ?>
          <p>Please add widgets to the right sidebar.</p>
        <?php endif; ?>

        <?php
        // Get the current post's primary category
        $categories = get_the_category();
        if ($categories) {
          $primary_category = $categories[0];

          // Query for 10 posts from the same category, excluding current post
          $related_posts = new WP_Query(array(
            'cat' => $primary_category->term_id,
            'posts_per_page' => 10,
            'post__not_in' => array(get_the_ID()),
            'post_status' => 'publish'
          ));

          if ($related_posts->have_posts()) : ?>
            <div class="related-posts mt-8">
              <h3 class="text-lg font-semibold mb-4">Related posts in <?php echo esc_html($primary_category->name); ?></h3>
              <ul class="space-y-2 page-category-menu">
                <?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
                  <li>
                    <a href="<?php the_permalink(); ?>" class="text-blue-600 hover:text-blue-800 text-sm">
                      <?php the_title(); ?>
                    </a>
                  </li>
                <?php endwhile; ?>
              </ul>
            </div>
        <?php endif;
          wp_reset_postdata();
        }
        ?>
      </div>
    </div>
    <?php if (is_active_sidebar('right-sidebar-footer')) : ?>
      <?php dynamic_sidebar('right-sidebar-footer'); ?>
    <?php else : ?>
      <p>Please add widgets to the right sidebar footer.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>