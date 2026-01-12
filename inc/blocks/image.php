<?php
/*
Block title: image
Block category: basic
Block icon: format-image
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $image = get_field('image', $block['id']);
  $width = get_field('width', $block['id']);
  $contained = get_field('contained', $block['id']);
  $framed = get_field('framed', $block['id']);
  $framed_classes = $framed ? 'border border-black rounded-3xl px-8 lg:px-12' : '';
  $block_id = $block['id'];
  $custom_id = get_field('custom_id', $block['id']);
  if ($custom_id) {
    $block_id = $custom_id;
  }
?>
  <section class="image-block <?= $contained ? 'container' : '' ?> <?= $framed_classes; ?>" id="<?= esc_attr($block_id); ?>">
    <?php if (!empty($image)) : ?>
      <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" class="<?= $width == 'full-width' ? 'w-full' : 'w-auto' ?>" />
    <?php endif; ?>
  </section>
<?php endif; ?>