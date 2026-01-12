<?php
/*
Block title: Alternate Images & Text
Block icon: align-wide
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $heading = get_field('heading', $block['id']);
  $block_id = $block['id'];
  $custom_id = get_field('custom_id', $block['id']);
  if ($custom_id) {
    $block_id = $custom_id;
  }
?>
  <section id="<?= $block_id; ?>" class="alternate-images-text">
    <?php if (!empty($heading)) : ?>
      <div class="text-content">
        <?= $heading; ?>
      </div>
    <?php endif; ?>
    <?php if (have_rows('items')) : ?>
      <?php $t = 0;
      while (have_rows('items')) : the_row();
        $image = get_sub_field('image');
        $text = get_sub_field('text');
      ?>

        <div class="flex flex-col <?= ($t % 2 === 0) ? 'lg:flex-row-reverse' : 'lg:flex-row'; ?> py-10 border-b border-cameo-100 gap-6">
          <?php if (!empty($image)) : ?>
            <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" class="w-60 h-60 object-cover mb-4 lg:mb-0" />
          <?php endif; ?>

          <div class="text-content flex-1 h3:mb-10">
            <?php if (!empty($text)) : ?>
              <?php echo wp_kses_post($text); ?>
            <?php endif; ?>
          </div>
        </div>

      <?php $t++;
      endwhile; ?>

    <?php endif; ?>

  </section>
<?php endif; ?>