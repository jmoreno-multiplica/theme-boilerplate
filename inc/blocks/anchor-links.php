<?php
/*
Block title: Anchor Links
Block icon: admin-links
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title = get_field('title', $block['id']);
?>
  <section class="anchor-links text-center bg-white border border-primary-700 p-6">
    <h2 class="font-medium mb-6"><?php echo esc_html($title); ?></h2>
    <?php if (have_rows('links')) : ?>
      <ul>
        <?php while (have_rows('links')) : the_row();
          $link = get_sub_field('link'); ?>

          <li><a href="<?php echo esc_url($link['url']); ?>" class="link text-sm"><?php echo esc_html($link['title']); ?></a></li>

        <?php endwhile; ?>
      </ul>

    <?php endif; ?>

  </section>
<?php endif; ?>