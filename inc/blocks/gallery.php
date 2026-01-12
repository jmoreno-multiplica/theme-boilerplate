<?php
/*
Block title: Gallery
Block icon: format-gallery
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $gallery = get_field('gallery', $block['id']);
?>
  <section class="gallery mt-10 mb-10">
    <?php if ($gallery) : ?>
      <div class="gallery-images grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-1">
        <?php foreach ($gallery as $image) : ?>
          <div class="gallery-item">
            <a href="<?= wp_get_attachment_image_url($image['ID'], 'large'); ?>">
              <img class="aspect-square object-cover cursor-pointer" src="<?= wp_get_attachment_image_url($image['ID'], 'large'); ?>" alt="<?= esc_attr($image['alt']); ?>">
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
<?php endif; ?>