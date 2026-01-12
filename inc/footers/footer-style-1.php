<?php
$logos = get_field('logos', 'option');
$footer_logo = get_field('footer_logo', 'option');

$social_media = get_field('social', 'option');
$footer_map = get_field('footer_map', 'option');
$contact_information = get_field('contact_information', 'option');
?>
<div class="pt-15 pb-6 bg-secondary-700 text-white">
  <div class="container">
    <?php if ($footer_logo) : ?>
      <img src="<?= $footer_logo['url'] ?>" alt="<?= esc_attr($footer_logo['alt']) ?>" class="h-14" />
    <?php endif; ?>
    <div class="flex flex-col lg:flex-row mt-12">
      <div class="w-full lg:w-1/2 lg:pr-20 flex flex-col justify-between">
        <div class="flex flex-col lg:flex-row">
          <div class="footer__menu lg:w-1/2">
            <h5 class="text-xs uppercase font-semibold mb-4">Explore Our Services</h5>
            <?php
            if (has_nav_menu('footer-menu')) {
              wp_nav_menu(array(
                'theme_location' => 'footer-menu',
              ));
            }
            ?>
          </div>

          <div class="footer__menu lg:w-1/2 mt-6 lg:mt-0">
            <h5 class="text-xs uppercase font-semibold mb-4">We are here for you</h5>
            <?php
            if (has_nav_menu('footer-menu-2')) {
              wp_nav_menu(array(
                'theme_location' => 'footer-menu-2',
              ));
            }
            ?>
          </div>
        </div>

        <div class="footer__logos hidden lg:flex items-center gap-7 flex-wrap xl:justify-start">
          <?php if ($logos) : ?>
            <?php foreach ($logos as $logo) : ?>
              <img src="<?= $logo['url'] ?>" alt="<?= esc_attr($logo['alt']) ?>" class="h-10" />
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="w-full lg:w-1/2 mt-10 lg:mt-0">
        <div class="grid 2xl:grid-cols-2 gap-6 2xl:gap-10">
          <div>
            <h5 class="text-xs uppercase font-semibold mb-4">Contact</h5>
            <div class="footer__contact">
              <?php if ($contact_information) : ?>
                <?= $contact_information ?>
              <?php endif; ?>
            </div>
          </div>
          <div>
            <h5 class="text-xs uppercase font-semibold mb-4">Social</h5>
            <div class="flex gap-8 footer__social">
              <?php if ($social_media['facebook_url']) : ?>
                <a href="<?php echo esc_url($social_media['facebook_url']); ?>" target="_blank" rel="noopener noreferrer" class="facebook">
                  Facebook
                </a>
              <?php endif; ?>
              <?php if ($social_media['instagram_url']) : ?>
                <a href="<?php echo esc_url($social_media['instagram_url']); ?>" target="_blank" rel="noopener noreferrer" class="instagram">
                  Instagram
                </a>
              <?php endif; ?>
              <?php if ($social_media['x_url']) : ?>
                <a href="<?php echo esc_url($social_media['x_url']); ?>" target="_blank" rel="noopener noreferrer" class="x">
                  X
                </a>
              <?php endif; ?>
              <?php if ($social_media['linkedin_url']) : ?>
                <a href="<?php echo esc_url($social_media['linkedin_url']); ?>" target="_blank" rel="noopener noreferrer" class="linkedin">
                  LinkedIn
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="mt-12 pt-12 border-t border-t-secondary-200 gap-10">
          <div class="footer__map">
            <h5 class="text-xs uppercase font-semibold mb-4">Location</h5>
            <div class="map-container">
              <?php
              if ($footer_map) {
                echo $footer_map;
              }
              ?>
            </div>
          </div>
        </div>

        <div class="footer__logos flex lg:hidden items-center gap-7 flex-wrap border-t border-t-secondary-200 pt-12 mt-6">
          <?php if ($logos) : ?>
            <?php foreach ($logos as $logo) : ?>
              <img src="<?= $logo['url'] ?>" alt="<?= esc_attr($logo['alt']) ?>" class="h-10" />
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="border-t border-t-secondary-200 pt-8 mt-8">
      <div class="footer__bottom-menu">
        <p class="">SEO and Web Design © <?php echo date('Y'); ?> Red Oak Recovery </p>
        <?php
        if (has_nav_menu('legal-menu')) {
          wp_nav_menu(array(
            'theme_location' => 'legal-menu',
          ));
        }
        ?>
      </div>
    </div>
  </div>
</div>