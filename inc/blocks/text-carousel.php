<?php
/*
Block title: Text & Carousel
Block icon: align-pull-left
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $images = get_field('images', $block['id']);
  $title    = get_field('title', $block['id']);
  $text = get_field('text', $block['id']);
  $link     = get_field('link', $block['id']);
?>
  <section class="text-carousel py-10 md:py-35 overflow-hidden">
    <div class="flex flex-col lg:flex-row items-center container">
      <div class="space-y-4 w-full xl:w-1/2 xl:pr-24 2xl:px-24 ">
        <?php if (!empty($title)): ?>
          <h2 class="text-secondary-700 font-medium h3"><?= esc_html($title); ?></h2>
        <?php endif; ?>
        <?php if ($text) : ?>
          <div class="text-gray-600"><?= $text; ?></div>
        <?php endif; ?>
        <?php if ($link) : ?>
          <a href="<?= esc_url($link['url']); ?>" class="btn btn--primary mt-8 w-full lg:w-fit lg:min-w-80"><?= esc_html($link['title']); ?></a>
        <?php endif; ?>
      </div>
      <div class="w-full lg:w-1/2 mt-14 lg:mt-0">
        <div class="text-carousel__images w-full rounded-2xl overflow-hidden">
          <div class="swiper">
            <div class="swiper-wrapper">
              <?php foreach ($images as $image) : ?>
                <div class="swiper-slide">
                  <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>" class="w-full aspect-4/3 object-cover" />
                </div>
              <?php endforeach; ?>
            </div>
            <div class="flex absolute w-full justify-center bottom-8 z-10 items-center">
              <div class="text-carousel__prev carousel-prev"></div>
              <div class="text-carousel__pagination swiper-pagination"></div>
              <div class="text-carousel__next carousel-next"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>