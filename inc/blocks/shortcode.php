<?php
/*
Block title: Shortcode
Block icon: shortcode
Block category: basic
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $shortcode = get_field('shortcode', $block['id']);
?>
  <?php if (!empty($shortcode)) : ?>
      <?php echo do_shortcode($shortcode); ?>
    <?php endif; ?>
<?php endif; ?>