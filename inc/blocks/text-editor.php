<?php
/*
Block title: Text Editor
Block category: content
Block icon: editor-paragraph
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $content = get_field('content');
  $width = get_field('width');
  $type = get_field('type');
  $type_class = '';
  $type === 'type-2' ? $type_class = 'border border-primary-500 px-6 py-12' : '';
  $type === 'type-3' ? $type_class = 'bg-primary-500 px-6 py-12 text-white' : '';
  $type === 'type-4' ? $type_class = 'bg-secondary-500 rounded-3xl p-4 text-white' : '';
  $type === 'type-5' ? $type_class = 'bg-brand-accent rounded-tl-3xl rounded-br-3xl p-4 text-white' : '';
  $custom_id = get_field('custom_id', $block['id']);
  $block_id = $block['id'];
  if ($custom_id) {
    $block_id = $custom_id;
  }
  $cover_image = get_field('cover_image');

?>
  <section class="text-editor text-content text-editor--<?= esc_attr($type); ?> <?= esc_attr($type_class); ?> py-12 <?= $width === 'contained' ? 'container' : '' ?> space-y-4" id="<?php echo esc_attr($block_id); ?>">
    <?php if ($cover_image) : ?>
      <div class="mb-6">
        <img src="<?php echo esc_url($cover_image['url']); ?>" alt="<?php echo esc_attr($cover_image['alt']); ?>" class="mx-auto w-full h-58 rounded-tl-4xl rounded-br-4xl object-cover" />
      </div>
    <?php endif; ?>
    <?php if (!empty($content)) : ?>
      <?php echo $content; ?>
    <?php endif; ?>
  </section>
<?php endif; ?>