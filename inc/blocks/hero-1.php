<?php
/*
Block title: Hero Type 1
Block icon: slides
Block category: hero-featured
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title    = get_field('title', $block['id']);
  $subtitle = get_field('subtitle', $block['id']);
  $text = get_field('text', $block['id']);
  $link     = get_field('button', $block['id']);
  $bg_image = get_field('bg_image', $block['id']);

?>
  <section class="hero-1 py-20 lg:py-30 text-white text-center bg-cover bg-center bg-brand relative">
    <div class="hero-1__bg absolute top-0 left-0 w-full h-full z-1">
      <?php if ($bg_image) : ?>
        <img src="<?= esc_url($bg_image['url']); ?>" alt="<?= esc_attr($bg_image['alt']); ?>" class="w-full h-full object-cover object-center" />
      <?php endif; ?>
    </div>
    <div class="container max-w-2xl mx-auto relative z-3">
      <div class="mb-2 h3"><?= $subtitle; ?></div>
      <h1 class="font-bold mb-2 text-inherit"><?= $title; ?></h1>
      <div class="mb-10 h5 mt-2 max-w-130 mx-auto"><?= $text; ?></div>
      <?php if ($link) : ?>
        <a href="<?= esc_url($link['url']); ?>" class="btn btn--secondary min-w-80"><?= esc_html($link['title']); ?></a>
      <?php endif; ?>

    </div>
  </section>
<?php endif; ?>