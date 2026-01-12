<?php
/*
Block title: Button
Block category: basic
Block icon: button
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $link = get_field('link', $block['id']);
  $alignment = get_field('alignment', $block['id']);
  $type = get_field('type', $block['id']);
  $full_width = get_field('full_width', $block['id']);

  $alignment_classes = '';
  switch ($alignment) {
    case 'left':
      $alignment_classes = 'text-left';
      break;
    case 'center':
      $alignment_classes = 'text-center';
      break;
    case 'right':
      $alignment_classes = 'text-right';
      break;
  }

  $type_classes = '';
  switch ($type) {
    case 'primary':
      $type_classes = 'btn--primary';
      break;
    case 'secondary':
      $type_classes = 'btn--secondary';
      break;
  }

  $full_width_classes = '';
  switch ($full_width) {
    case 'yes':
      $full_width_classes = 'w-full';
      break;
  }
  $button_classes = $full_width_classes . ' ' . $type_classes;
?>
  <section class="button py-9 <?= $alignment_classes; ?>">
    <?php if (!empty($link)) : ?>
      <?php
      echo '<a href="' . esc_url($link['url']) . '" class="btn ' . esc_attr($button_classes) . '">' .
        esc_html($link['title']) .
        '</a>';
      ?>
    <?php endif; ?>
  </section>
<?php endif; ?>