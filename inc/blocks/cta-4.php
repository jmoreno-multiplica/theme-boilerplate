<?php
/*
Block title: Call to Action 4
Block icon: megaphone
Block category: call-to-action
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title = get_field('title', $block['id']);
  $subtitle = get_field('subtitle', $block['id']);
  $link = get_field('link', $block['id']);
  $block_id = $block['id'];
  $custom_id = get_field('custom_id', $block['id']);
  if ($custom_id) {
    $block_id = $custom_id;
  }
?>
  <section class="cta-4 mt-8 p-8 text-center bg-classic-light-blue rounded-3xl" id="<?= esc_attr($block_id); ?>">
    <h2 class="mb-4 h3"><?= esc_html($title); ?></h2>
    <p class="mb-8 text-sm"><?= esc_html($subtitle); ?></p>
    <?php if ($link) : ?>
      <a class="btn btn--primary" href="<?= esc_url($link['url']); ?>" target="<?= esc_attr($link['target'] ? $link['target'] : '_self'); ?>">
        <?= esc_html($link['title']); ?>
      </a>
    <?php endif; ?>
  </section>
<?php endif; ?>