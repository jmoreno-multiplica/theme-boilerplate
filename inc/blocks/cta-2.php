<?php
/*
Block title: Call to Action 2
Block icon: megaphone
Block category: call-to-action
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $bg_image = get_field('background_image', $block['id']);
  $title    = get_field('title', $block['id']);
  $subtitle = get_field('subtitle', $block['id']);
  $text = get_field('text', $block['id']);
  $button   = get_field('button', $block['id']);
?>
  <section class="cta-2 flex flex-col-reverse lg:flex-row">
    <div class="lg:w-1/2 py-12 px-4 lg:pr-0 text-white bg-primary-700 lg:min-h-[550px] flex justify-end items-center">
      <div class="xl:max-w-138 2xl:max-w-166 lg:pr-8 xl:pr-15">
        <h2 class="font-bold mb-2 text-inherit"><?= $title; ?></h2>
        <?php if ($subtitle) : ?>
          <h4 class="font-medium mb-6 text-inherit"><?= esc_html($subtitle); ?></h4>
        <?php endif; ?>
        <div class="2xl:max-w-2xl mb-6">
          <?= $text; ?>
        </div>
        <?php if ($button) : ?>
          <a href="<?= esc_url($button['url']); ?>" class="btn btn--secondary w-full lg:w-fit"><?= esc_html($button['title']); ?></a>
        <?php endif; ?>
      </div>
    </div>
    <div class="lg:w-1/2 bg-cover bg-center h-[285px] lg:h-auto" style="background-image: url('<?= $bg_image['url'] ?>');">

    </div>
  </section>
<?php endif; ?>