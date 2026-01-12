<?php
/*
Block title: Embed
Block icon: embed-video
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $embed = get_field('embed', $block['id']);
?>
  <section class="embed mt-4 mb-10">
    <?= $embed; ?>
  </section>
<?php endif; ?>