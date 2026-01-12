<?php
/*
Block title: Cards Row
Block icon: columns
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
  <section class="cards-row py-20">
    <div class="container">
      <div class="cards-row__heading text-center max-w-4xl mx-auto">
        <?php if ($title): ?>
          <h2 class="h3 text-secondary-700 font-medium"><?= esc_html($title); ?></h2>
        <?php endif; ?>
        <?php if ($text): ?>
          <div class="text-gray-600 mt-4 max-w-3xl mx-auto"><?= $text; ?></div>
        <?php endif; ?>
      </div>

      <div class="cards-row__content grid grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-6 mt-10">

        <?php if (have_rows('cards')) :
          $cards = get_field('cards');
          $count = is_array($cards) ? count($cards) : 0;
          while (have_rows('cards')) : the_row();
            $title = get_sub_field('title');
            $subtitle = get_sub_field('subtitle');
            $image = get_sub_field('image');
            $is_last_odd = (get_row_index() == $count && $count % 2 != 0);
            $center_classes = $is_last_odd ? ' col-span-2 justify-self-center w-[calc(50%-1rem)] lg:col-span-1 lg:justify-self-auto lg:w-auto' : '';
        ?>
            <div class="cards-row__card flex flex-col border border-cameo-100 rounded-lg overflow-hidden <?= $center_classes; ?>">
              <div class="relative">
                <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" class="aspect-square w-full object-cover" />
                <?php if ($subtitle) : ?>
                  <div class="absolute bottom-3 left-0 w-full flex justify-center">
                    <h6 class="text-sm w-fit bg-cameo-100 px-2 py-[2px] rounded-sm"><?= esc_html($subtitle); ?></h6>
                  </div>
                <?php endif; ?>
              </div>
              <div class="flex flex-col justify-center py-3 ">
                <?php if ($title) : ?>
                  <h4 class="text-sm lg:text-lg text-secondary-700 text-center"><?= esc_html($title); ?></h4>
                <?php endif; ?>
              </div>

            </div>
        <?php endwhile;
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