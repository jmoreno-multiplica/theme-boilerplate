<?php
get_header(); ?>

<main id="main" class="site-main" role="main">

  <div class="container py-30 text-center">
    <h1 class="mb-4">Oops! That page can’t be found.</h1>
    <p>It looks like nothing was found at this location. Maybe try one of the links below or a search?</p>

    <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
      <div class="max-w-2xl mx-auto mt-6 ">
        <input
          type="search"
          class="search-field border-2 border-primary-100 rounded-4xl w-full py-2 px-4 h-13 pl-12"
          placeholder="<?php echo esc_attr_x('Search...', 'placeholder'); ?>"
          value="<?php echo get_search_query(); ?>"
          style="background: url('/wp-content/themes/framework-child/inc/svg/search.svg') 24px center no-repeat;"
          name="s" />
      </div>
    </form>
  </div>
</main>

<?php get_footer(); ?>