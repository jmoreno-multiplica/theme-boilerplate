<?php

/**
 * Blog Categories Menu Template Part
 */

// Get all categories
$categories = get_categories(array(
  'orderby' => 'name',
  'order'   => 'ASC',
  'hide_empty' => true
));

if (!empty($categories)) : ?>
  <nav class="blog-categories-menu page-category-menu">
    <h5 class="font-semibold">Woodland Recovery Center Mississippi Blog Categories</h5>
    <ul class="categories-list">
      <?php foreach ($categories as $category) : ?>
        <li class="category-item">
          <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"
            class="category-link <?php echo (is_category($category->term_id)) ? 'active' : ''; ?>">
            <?php echo esc_html($category->name); ?>
            <span class="post-count">(<?php echo $category->count; ?>)</span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
<?php endif; ?>