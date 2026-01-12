<?php
/*
Block title: Text & Image
Block icon: align-pull-left
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $image = get_field('image', $block['id']);
  $title    = get_field('title', $block['id']);
  $subtitle = get_field('subtitle', $block['id']);
  $text = get_field('text', $block['id']);
  $link     = get_field('link', $block['id']);
?>
  <section class="text-image py-10 lg:py-26 bg-gray-200">
    <div class="flex flex-col lg:flex-row items-center container">
      <div class="space-y-4 w-full lg:w-1/2 2xl:pl-28 lg:pr-8">
        <?php if (!empty($title)): ?>
          <h2 class="h3 text-secondary-700 font-medium"><?= esc_html($title); ?></h2>
        <?php endif; ?>
        <?php if ($subtitle) : ?>
          <h6 class=" font-semibold"><?= esc_html($subtitle); ?></h6>
        <?php endif; ?>
        <div class="text-gray-600"><?= $text; ?></div>
        <?php if ($link) : ?>
          <a href="<?= esc_url($link['url']); ?>" class="btn btn--secondary mt-8 w-full lg:w-fit"><?= esc_html($link['title']); ?></a>
        <?php endif; ?>
      </div>
      <div class="w-full lg:w-1/2 mt-14 lg:mt-0 lg:pl-28">
        <div class="text-image__image w-full rounded-xl overflow-hidden">
          <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" class="w-full aspect-4/3 object-cover" />
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>