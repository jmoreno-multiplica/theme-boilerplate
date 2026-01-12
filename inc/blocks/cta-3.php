<?php
/*
Block title: Call to Action 3
Block icon: megaphone
Block category: call-to-action
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title = get_field('title', $block['id']);
  $subtitle = get_field('subtitle', $block['id']);
  $image = get_field('image', $block['id']);
?>
  <section class="cta-3 mt-12 bg-secondary-gray-2 py-15">
    <div class="container text-center">
      <h2 class="mb-4 h3 font-semibold"><?= esc_html($title); ?></h2>
      <p class="text-sm"><?= esc_html($subtitle); ?></p>
      <?php if ($image) : ?>
        <div class="mt-8">
          <img class="mx-auto w-full max-w-xl" src="<?= wp_get_attachment_image_url($image['ID'], 'full'); ?>" alt="<?= esc_attr($image['alt']); ?>">
        </div>
      <?php endif; ?>

      <div class="mt-8 flex flex-col lg:flex-row justify-center gap-4 lg:gap-16">
        <?php if (have_rows('buttons')) : ?>

          <?php while (have_rows('buttons')) : the_row();
            $link = get_sub_field('button');
            $type = get_sub_field('type'); ?>
            <?php if ($link) : ?>
              <a class="btn <?= $type === 'Primary' ? 'btn--primary' : 'btn--secondary' ?>" href="<?= esc_url($link['url']); ?>" target="<?= esc_attr($link['target'] ? $link['target'] : '_self'); ?>">
                <?= esc_html($link['title']); ?>
              </a>
            <?php endif; ?>

          <?php endwhile; ?>

        <?php endif; ?>

      </div>
    </div>
  </section>
<?php endif; ?>