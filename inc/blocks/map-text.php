<?php
/*
Block title: Map & Text
Block icon: location
Block category: content
*/

?>


<?php if (is_admin()) :
  include __DIR__ . '/utils/preview.php';
else :
  $map    = get_field('map', $block['id']);
  $text = get_field('text', $block['id']);
?>
  <section class="map-text pt-10">
    <div class="container flex flex-col lg:flex-row">
      <?php if ($map) : ?>
        <div class="map-text__map w-full lg:w-1/2 h-96 lg:h-auto">
          <?= $map; ?>
        </div>
      <?php endif; ?>
      <div class="map-text__content text-content w-full lg:w-1/2 pl-0 lg:pl-10 mt-10 lg:mt-0">
        <?= $text; ?>
      </div>

    </div>
  </section>
<?php endif; ?>