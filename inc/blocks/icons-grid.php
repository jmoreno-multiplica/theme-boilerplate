<?php
/*
Block title: Icon Cards Grid
Block icon: screenoptions
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $heading = get_field('heading', $block['id']);
?>
  <section class="icons-grid mt-12">

    <div class="text-content">
      <?= $heading ?>
    </div>

    <?php
    $cards = get_field('cards');
    if ($cards) :
      $total_cards = count($cards);
      $is_odd_total = ($total_cards % 2 !== 0);
      $current_index = 0;
    ?>
      <div class="grid grid-cols-2 mt-8 gap-4">
        <?php while (have_rows('cards')) : the_row();
          $current_index++;
          $is_last_item = ($current_index === $total_cards);

          $card_classes = "icons-grid__card p-4 text-center rounded-2xl";
          if ($is_odd_total && $is_last_item) {
            $card_classes .= " col-span-2";
          }

          $icon = get_sub_field('icon');
          $text = get_sub_field('text');
        ?>
          <div class="<?= $card_classes; ?>">
            <?php if ($icon) : ?>
              <div class="icons-grid__card-icon mb-4">
                <img src="<?= esc_url($icon['url']); ?>" alt="<?= esc_attr($icon['alt']); ?>" class="mx-auto w-auto h-10" />
              </div>
            <?php endif; ?>

            <?php if ($text) : ?>
              <div class="icons-grid__card-text text-sm"><?= $text; ?></div>
            <?php endif; ?>
          </div>

        <?php endwhile; ?>
      </div>
    <?php endif; ?>

  </section>
<?php endif; ?>