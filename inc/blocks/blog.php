<?php
/*
Block title: Blog
Block icon: welcome-write-blog
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :

?>
  <section class="blog">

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
                <?php the_title(sprintf('<h3 class="entry-title h4 font-semibold"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h3>'); ?>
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

  </section>
<?php endif; ?>