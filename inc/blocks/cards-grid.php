<?php
/*
Block title: Cards Grid
Block icon: grid-view
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title = get_field('title', $block['id']);
  $text = get_field('text', $block['id']);
  $link = get_field('link', $block['id']);
?>
  <section class="cards-grid py-20">
    <div class="container">
      <div class="cards-grid__heading text-center max-w-2xl mx-auto">
        <?php if ($title): ?>
          <h2 class="h3 text-secondary-700 font-medium"><?= esc_html($title); ?></h2>
        <?php endif; ?>
        <?php if ($text): ?>
          <div class="text-gray-600 h4 mt-4"><?= $text; ?></div>
        <?php endif; ?>
      </div>

      <div class="cards-grid__content grid grid-cols-1 lg:grid-cols-2 gap-8 mt-10">

        <?php if (have_rows('cards')) : while (have_rows('cards')) : the_row();
            $title = get_sub_field('title');
            $card_link = get_sub_field('link');
            $image = get_sub_field('image');
        ?>
            <?php if ($card_link) { ?>
              <a href="<?= esc_url($card_link['url']); ?>" target="<?= $card_link['target'] ?? '_self' ?>" class="cards-grid__card flex border border-cameo-100 rounded-lg overflow-hidden">
                <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" class="w-30 lg:w-1/2 h-full min-h-30 lg:h-38 object-cover" />
                <div class="flex flex-col justify-center pl-6 pr-4 py-4 flex-1">
                  <div>
                    <?php if ($title) : ?>
                      <h4 class="font-medium text-secondary-700"><?= esc_html($title); ?></h4>
                    <?php endif; ?>
                  </div>
                  <?php if ($card_link && !empty($card_link['url'])) : ?>
                    <span class="link text-sm mt-2 inline-block"><?= esc_html($card_link['title']); ?></span>
                  <?php endif; ?>
                </div>
              </a>
        <?php }
          endwhile;
        endif; ?>

      </div>


      <?php if ($link): ?>
        <div class="text-center mt-10">
          <a href="<?= esc_url($link['url']); ?>" class="btn btn--primary mt-8 w-full lg:w-fit lg:min-w-80"><?= esc_html($link['title']); ?></a>
        </div>
      <?php endif; ?>

    </div>

  </section>
<?php endif; ?>