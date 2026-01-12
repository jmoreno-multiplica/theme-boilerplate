<?php
/*
Block title: Heading
Block category: basic
Block icon: editor-textcolor
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $title     = get_field('title');
  $type      = strtolower((string) get_field('type'));
  $alignment = get_field('alignment');
  $contained = get_field('contained');

  // Asegura que el tag sea válido (h1–h6)
  $allowed_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
  $tag = in_array($type, $allowed_tags, true) ? $type : 'h2';

  // Mapea la alineación a una clase (ajústalo a tu CSS)
  $align_map = [
    'Left'   => 'text-left',
    'Center' => 'text-center',
    'Right'  => 'text-right',
  ];
  $align_class = isset($align_map[$alignment]) ? $align_map[$alignment] : '';
  $contained_class = $contained ? 'container' : '';

?>
  <section class="heading text-content <?= $contained_class; ?>">
    <?php if (!empty($title)) : ?>
      <?php
      echo '<' . $tag . ($align_class ? ' class="' . esc_attr($align_class) . '"' : '') . '>' .
        esc_html($title) .
        '</' . $tag . '>';
      ?>
    <?php endif; ?>
  </section>
<?php endif; ?>