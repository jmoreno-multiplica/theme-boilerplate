<?php

if (!empty($block['data']['preview_image_help']) && !empty($is_preview)) {
  echo '<img src="' . esc_url($block['data']['preview_image_help']) . '" alt="" style="width:100%;height:auto;display:block;" />';
  return;
}
?>

<div style="padding: 12px 40px; background: #f3f4f5">
  <h2><?= $block['title']; ?></h2>
</div>