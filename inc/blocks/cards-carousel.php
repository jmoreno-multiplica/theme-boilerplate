<?php
/*
Block title: Cards Carousel
Block icon: images-alt2
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title    = get_field('title', $block['id']);
  $subtitle = get_field('subtitle', $block['id']);
  $text = get_field('text', $block['id']);
  $link     = get_field('link', $block['id']);
?>
  <section class="cards-carousel py-20 overflow-hidden bg-gray-200">
    <div class="container">

      <div class="cards-carousel__heading text-center">
        <?php if ($title) : ?>
          <h2 class="text-secondary-700 mb-4 font-medium"><?= esc_html($title); ?></h2>
        <?php endif; ?>
        <?php if ($subtitle) : ?>
          <h6 class="font-semibold mb-4"><?= esc_html($subtitle); ?></h6>
        <?php endif; ?>
        <?php if ($text) : ?>
          <div class="max-w-140 mx-auto text-gray-600"><?= $text; ?></div>
        <?php endif; ?>
      </div>

      <div class="cards-carousel__content mt-14">
        <div class="cards-carousel__swiper">
          <div class="swiper-wrapper">
            <?php if (have_rows('cards')) : ?>

              <?php while (have_rows('cards')) : the_row(); ?>

                <?php
                $card_image = get_sub_field('image');
                $card_title = get_sub_field('title');
                $card_text = get_sub_field('text');
                $card_link = get_sub_field('link');
                $card_classes = 'cards-carousel__card bg-white border border-cameo-100 rounded-xl shrink-0 w-xs! lg:w-121! swiper-slide h-auto! overflow-hidden flex flex-col';

                ?>
                <? if ($card_link && !empty($card_link['url'])) : ?>
                  <a href="<?= esc_url($card_link['url']); ?>" target="<?= $card_link['target'] ?? '_self' ?>" class="<?= $card_classes ?>">
                  <? else : ?>
                    <div class="<?= $card_classes ?>">
                    <? endif; ?>
                    <div class="">
                      <?php if ($card_image) : ?>
                        <img src="<?= esc_url($card_image['url']); ?>" alt="<?= esc_attr($card_image['alt']); ?>" class="w-full h-62 lg:h-80 object-cover" />
                      <?php endif; ?>
                      <div class="pt-4 px-6 pb-8 flex flex-col justify-between flex-1">
                        <div>
                          <?php if ($card_title) : ?>
                            <h4 class="font-medium mb-2 text-secondary-700"><?= esc_html($card_title); ?></h4>
                          <?php endif; ?>
                          <?php if ($card_text) : ?>
                            <div class="text-sm text-gray-600"><?= $card_text; ?></div>
                          <?php endif; ?>
                        </div>
                        <?php if ($card_link && !empty($card_link['url'])) : ?>
                          <span class="link mt-8 inline-block"><?= esc_html($card_link['title']); ?></span>
                        <?php endif; ?>
                      </div>
                    </div>
                    <? if ($card_link && !empty($card_link['url'])) : ?>
                  </a>
                <? else : ?>
          </div>
        <? endif; ?>
      <?php endwhile; ?>

    <?php endif; ?>
        </div>

        <div class="cards-carousel__nav">
          <div class="swiper-pagination cards-carousel__pagination"></div>
          <div class="cards-carousel__arrows">
            <button class="cards-carousel__prev carousel-prev"><i class="fa fa-chevron-left"></i></button>
            <button class="cards-carousel__next carousel-next"><i class="fa fa-chevron-right"></i></button>
          </div>
        </div>

      </div>

    </div>

    <div class="text-center mt-10">
      <?php if ($link) : ?>
        <a href="<?= esc_url($link['url']); ?>" class="btn btn--primary w-full lg:w-fit"><?= esc_html($link['title']); ?></a>
      <?php endif; ?>
    </div>

  </section>
<?php endif; ?>