<?php

$default_page_featured_image = get_field('default_page_featured_image', 'option');
$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');

if (!$featured_image && $default_page_featured_image) {
  $featured_image = $default_page_featured_image['url'];
}
get_header(); ?>

<main id="main" class="site-main" role="main">

  <div class="page-content">
    <section class="pt-4 bg-white">
      <div class="relative z-2 flex flex-col gap-8 container">
        <?php
        wp_reset_postdata();
        if (function_exists('yoast_breadcrumb')) {
          yoast_breadcrumb('<div class="breadcrumbs text-xs">', '</div>');
        } ?>

      </div>
    </section>


    <div class="container mx-auto px-4 py-8 lg:py-16 flex flex-col lg:flex-row gap-8 relative">

      <article class="content w-full lg:w-3/4">
        <?php if (is_active_sidebar('post-header-sidebar')) : ?>
          <?php dynamic_sidebar('post-header-sidebar'); ?>
        <?php endif; ?>
        <?php
        if (have_posts()) :
          while (have_posts()) : the_post();
            $categories = get_the_category(); ?>
            <header class="mb-10">
              <h1 class="h2 font-bold"><?php the_title(); ?></h1>
              <div class="meta">
                <div class="flex entry-meta text-sm text-gray-600 mb-4 mt-2">
                  <span class="post-date mr-4"><?php echo get_the_date(); ?></span>
                  <a class="post-category link" href="<?php echo site_url('/category/' . $categories[0]->slug); ?>"><?php echo $categories[0]->name; ?></a>
                </div>
              </div>
              <div class="featured-image mt-6">
                <?php if ($featured_image) : ?>
                  <img src="<?php echo esc_url($featured_image); ?>" alt="<?php the_title(); ?>" class="w-full" />
                <?php endif; ?>
              </div>
            </header>

            <div class="text-content">
              <?php the_content(); ?>
            </div>

            <div class="post-tags">
              <?php the_tags('<div class="tags mt-6"><strong>Tags:</strong> ', ', ', '</div>'); ?>
            </div>

            <div class="post--prev-next border-y border-y-secondary-gray-3 py-4 mt-6 flex flex-col lg:flex-row gap-4">
              <?php
              $prev_post = get_previous_post();
              $next_post = get_next_post();
              ?>
              <div class="prev-post w-full md:w-1/2">
                <?php if (!empty($prev_post)) : ?>
                  <span>Previous:</span><br>
                  <a href="<?php echo get_permalink($prev_post->ID); ?>" class="link">&laquo; <?php echo esc_html(get_the_title($prev_post->ID)); ?></a>
                <?php endif; ?>
              </div>

              <div class="next-post w-full md:w-1/2">
                <?php if (!empty($next_post)) : ?>
                  <span>Next:</span><br>
                  <a href="<?php echo get_permalink($next_post->ID); ?>" class="link"><?php echo esc_html(get_the_title($next_post->ID)); ?> &raquo;</a>
                <?php endif; ?>
              </div>
            </div>
        <?php
          endwhile;
        else :
          echo '<p>No content found</p>';
        endif;
        ?>
      </article>
      <div class="sidebar w-full lg:w-1/4 sticky top-2">
        <?php if (is_active_sidebar('post-right-sidebar')) : ?>
          <?php dynamic_sidebar('post-right-sidebar'); ?>
        <?php else : ?>
          <p>Please add widgets to the right sidebar.</p>
        <?php endif; ?>

        <?php
        //include get_stylesheet_directory() . '/inc/template-parts/blog-categories.php';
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