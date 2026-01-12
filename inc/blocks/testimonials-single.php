<?php
/*
Block title: Testimonials Single
Block icon: slides
Block category: testimonials
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title = get_field('title', $block['id']);
  $quote = get_field('quote', $block['id']);
  $author = get_field('author', $block['id']);
  $style = get_field('style', $block['id']);
  $style_classes = '';
  $style === 'dark' ? $style_classes = 'text-white bg-primary-500' : $style_classes = 'border border-primary-500';

?>
  <section class="testimonials-single <?= $style_classes ?> p-6 mt-6">
    <h2 class="mb-4 text-primary text-center text-lg uppercase font-semibold"><?= esc_html($title); ?></h2>
    <blockquote>
      <p class="text-lg mb-4"><?php echo esc_html($quote); ?></p>
      <cite class="text-right block">- <?php echo esc_html($author); ?></cite>
    </blockquote>
  </section>
<?php endif; ?>