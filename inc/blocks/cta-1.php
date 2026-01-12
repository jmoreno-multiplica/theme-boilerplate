<?php
/*
Block title: Call to Action 1
Block icon: megaphone
Block category: call-to-action
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $bg_image = get_field('background_image', $block['id']);
  $title    = get_field('title', $block['id']);
  $text = get_field('text', $block['id']);
  $button   = get_field('button', $block['id']);
?>
  <section class="cta-1 bg-cover relative bg-center py-15" style="background-image: url('<?= $bg_image['url'] ?>');">
    <div class="container text-center relative z-10">
      <div class="bg-white xl:ml-15 xl:mr-15 p-8 lg:p-10 rounded-2xl">
        <h3 class="font-bold mb-4"><?= $title; ?></h3>
        <div class="max-w-2xl mb-6 mx-auto">
          <?= $text; ?>
        </div>

        <?php if ($button) : ?>
          <a href="<?= esc_url($button['url']); ?>" class="btn btn--primary w-full lg:w-fit px-0 lg:px-8"><?= esc_html($button['title']); ?></a>
        <?php endif; ?>
      </div>
    </div>
  </section>
<?php endif; ?>