<?php
/*
Block title: FAQ
Block icon: editor-help
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title = get_field('title', $block['id']);
  $block_id = $block['id'];
  $custom_id = get_field('custom_id', $block['id']);
  if ($custom_id) {
    $block_id = $custom_id;
  }
?>
  <section class="faq" id="<?= esc_attr($block_id); ?>">
    <h2 class="font-semibold mb-4 h3"><?= esc_html($title); ?></h2>

    <?php if (have_rows('items')) : ?>
      <div class="faq-items border border-secondary-gray-3">
        <?php $f = 0;
        while (have_rows('items')) : the_row(); ?>

          <div class="faq-item <?= $f === 0 ? 'active' : ''; ?>">
            <h3 class="faq-question font-semibold border-b border-t border-cameo-100 p-4 text-lg cursor-pointer flex items-center gap-3 hover:text-secondary">
              <span class="faq-question__plus">
                <svg class="w-4" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" alt="Image " title="Image ">
                  <path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
                </svg>
              </span>
              <span class="faq-question__minus">
                <svg class="w-4" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" alt="Image " title="Image ">
                  <path fill="currentColor" d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
                </svg>
              </span>
              <?= esc_html(get_sub_field('question')); ?>
            </h3>
            <div class="faq-answer p-4 <?= $f === 0 ? 'active' : ''; ?>"><?= get_sub_field('answer'); ?></div>
          </div>

        <?php $f++;
        endwhile; ?>
      </div>
    <?php endif; ?>

  </section>
<?php endif; ?>