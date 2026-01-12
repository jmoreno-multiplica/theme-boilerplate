<?php
/*
Block title: Text & Image type 2
Block icon: align-pull-left
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $image = get_field('image', $block['id']);
  $text    = get_field('text', $block['id']);
  $image_position = get_field('image_position', $block['id']);
  $block_id = $block['id'];
  $custom_id = get_field('custom_id', $block['id']);
  if ($custom_id) {
    $block_id = $custom_id;
  }
  $image_position_class = $image_position === 'left' ? 'lg:flex-row' : 'lg:flex-row-reverse';
?>
  <section class="text-image-2 flex flex-col gap-6 <?= $image_position_class ?>" id="<?= $block_id ?>">
    <?php if ($image) { ?>
      <div class="w-full lg:w-60">
        <div class="text-image-2__image">
          <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" class="max-w-full" />
        </div>
      </div>
    <?php } ?>
    <div class="w-full flex-1 text-content">
      <?= $text; ?>
    </div>
  </section>
<?php endif; ?>