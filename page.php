<?php

$default_page_featured_image = get_field('default_page_featured_image', 'option');
$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');

if (!$featured_image && $default_page_featured_image) {
  $featured_image = $default_page_featured_image['url'];
}
$excerpt = get_the_excerpt();
$custom_page_title = get_field('custom_page_title', get_the_ID());
get_header(); ?>

<main id="main" class="site-main bg-gray-200" role="main">

  <section class="pt-4 pb-10 bg-white border-b border-cameo-100">
    <div class="relative z-2 flex flex-col gap-8 container">
      <?php
      wp_reset_postdata();
      if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<div class="breadcrumbs text-xs">', '</div>');
      } ?>
      <div class="flex flex-col gap-4 max-w-4xl">
        <h1 class="h2 font-semibold text-secondary-900"><?php echo $custom_page_title ? $custom_page_title : the_title(); ?></h1>
        <p class="h5"><?php echo $excerpt; ?></p>
      </div>
    </div>
  </section>

  <div class="page-content">
    <div class="container mx-auto px-4 py-8 lg:py-16 flex flex-col lg:flex-row gap-8 relative items-start">
      <div class="content w-full lg:w-3/4">
        <?php
        if (have_posts()) :
          while (have_posts()) : the_post();
            the_content();
          endwhile;
        else :
          echo '<p>No content found</p>';
        endif;
        ?>
      </div>
      <div class="sidebar w-full lg:w-1/4 border border-cameo-100 bg-white p-6">
        <?php if (is_active_sidebar('right-sidebar')) : ?>
          <?php dynamic_sidebar('right-sidebar'); ?>
        <?php else : ?>
          <p>Please add widgets to the right sidebar.</p>
        <?php endif; ?>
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