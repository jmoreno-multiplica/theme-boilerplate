<?php

/**
 * Child Theme Functions
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
  exit;
}

/*--------------------------------------------------------------
# Critical CSS [Hero + Tailwind.prod]
--------------------------------------------------------------*/
function red_oak_inline_all_css()
{
  // $css_files = [
  //     get_stylesheet_directory() . '/inc/css/tailwind.prod.css',
  //     get_stylesheet_directory() . '/inc/css/critical.css',
  // ];

  $css_files = [
    get_stylesheet_directory() . '/inc/css/critical.css',
  ];

  echo '<style class="critical-css" id="critical-css">';

  foreach ($css_files as $file) {
    if (file_exists($file)) {
      echo file_get_contents($file);
    }
  }

  echo '</style>';
}
add_action('wp_head', 'red_oak_inline_all_css', 1);

/*--------------------------------------------------------------
# Enable Full Tailwind to development and enque Custom Styles 
--------------------------------------------------------------*/
function child_theme_enqueue_styles()
{

  wp_enqueue_style(
    'custom-styles',
    get_stylesheet_directory_uri() . '/inc/css/style.css',
    array(),
    file_exists(get_stylesheet_directory() . '/inc/css/style.css') ?
      filemtime(get_stylesheet_directory() . '/inc/css/style.css') : null
  );
}
add_action('wp_enqueue_scripts', 'child_theme_enqueue_styles', 21);

/*--------------------------------------------------------------
# Enqueue Font Awesome
--------------------------------------------------------------*/
function theme_enqueue_icons()
{

  // Enqueue Font Awesome
  wp_enqueue_style(
    'font-awesome',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
    [],
    '6.5.1'
  );
}
add_action('wp_enqueue_scripts', 'theme_enqueue_icons');


/*--------------------------------------------------------------
# Enqueue Scripts
--------------------------------------------------------------*/
function enqueue_custom_scripts()
{
  wp_enqueue_script(
    'custom-script',
    get_stylesheet_directory_uri() . '/inc/js/custom-scripts.js',
    array(),
    file_exists(get_stylesheet_directory() . '/inc/js/custom-scripts.js') ? filemtime(get_stylesheet_directory() . '/inc/js/custom-scripts.js') : null,
    true
  );
}


/*--------------------------------------------------------------
# Disable Comments
--------------------------------------------------------------*/
add_action('admin_init', function () {
  global $pagenow;

  // Redirect if trying to access the comments page
  if ($pagenow === 'edit-comments.php') {
    wp_safe_redirect(admin_url());
    exit;
  }

  // Remove the recent comments meta box from the dashboard
  remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

  // Disable support for comments and trackbacks in all post types
  foreach (get_post_types() as $post_type) {
    if (post_type_supports($post_type, 'comments')) {
      remove_post_type_support($post_type, 'comments');
      remove_post_type_support($post_type, 'trackbacks');
    }
  }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page from the admin menu
add_action('admin_menu', function () {
  remove_menu_page('edit-comments.php');
});

// Remove comments links from the admin bar
add_action('init', function () {
  if (is_admin_bar_showing()) {
    remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
  }
});

/*--------------------------------------------------------------
# Remove Unused WordPress Features
--------------------------------------------------------------*/
function remove_unnecessary_wp_features()
{
  // Remove REST API links
  remove_action('wp_head', 'rest_output_link_wp_head');
  remove_action('wp_head', 'wp_oembed_add_discovery_links');

  // Remove WordPress version
  remove_action('wp_head', 'wp_generator');

  // Remove wlwmanifest link
  remove_action('wp_head', 'wlwmanifest_link');

  // Remove RSD link
  remove_action('wp_head', 'rsd_link');

  // Remove shortlink
  remove_action('wp_head', 'wp_shortlink_wp_head');

  // Remove feed links
  remove_action('wp_head', 'feed_links', 2);
  remove_action('wp_head', 'feed_links_extra', 3);
}
add_action('init', 'remove_unnecessary_wp_features');

/*--------------------------------------------------------------
# Additional Functions
--------------------------------------------------------------*/
require_once get_stylesheet_directory() . '/inc/custom-functions.php';

/*--------------------------------------------------------------
# Bradford Health Schema
# Adds a checkbox to individual pages to include a JSON-LD 
# Organization schema in the <head> if selected.
--------------------------------------------------------------*/

/**
 * Register a custom metabox in the Page editor.
 */
function custom_schema_metabox()
{
  add_meta_box(
    'custom_schema_metabox',              // Unique ID
    'Bradford Health Schema',            // Box title
    'custom_schema_metabox_callback',    // Callback function
    'page',                              // Post type ('page' or 'post')
    'side',                              // Context (side column)
    'default'                            // Priority
  );
}
add_action('add_meta_boxes', 'custom_schema_metabox');

/**
 * Render the checkbox field inside the metabox.
 */
function custom_schema_metabox_callback($post)
{
  // Retrieve current value of the checkbox
  $value = get_post_meta($post->ID, '_include_schema', true);

  // Add nonce for security
  wp_nonce_field('custom_schema_nonce_action', 'custom_schema_nonce');
?>
  <label>
    <input type="checkbox" name="include_schema" value="1" <?php checked($value, '1'); ?> />
    Include Bradford Health Schema (sameAs)
  </label>
<?php
}

/**
 * Save the checkbox value when the page is saved.
 */
function save_custom_schema_metabox($post_id)
{
  // Verify nonce
  if (!isset($_POST['custom_schema_nonce']) || !wp_verify_nonce($_POST['custom_schema_nonce'], 'custom_schema_nonce_action')) {
    return;
  }

  // Avoid autosave conflicts
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return;
  }

  // Update or delete meta based on checkbox status
  if (isset($_POST['include_schema'])) {
    update_post_meta($post_id, '_include_schema', '1');
  } else {
    delete_post_meta($post_id, '_include_schema');
  }
}
add_action('save_post', 'save_custom_schema_metabox');

/**
 * Conditionally output the Organization JSON-LD schema in the <head>.
 */
add_action('wp_head', function () {
  if (is_singular('page')) {
    global $post;

    // Check if schema checkbox is enabled for this page
    $include_schema = get_post_meta($post->ID, '_include_schema', true);

    if ($include_schema === '1') {
      // Output the JSON-LD structured data
      echo '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org",
        "@type" => "Organization",
        "name" => "Bradford Health Services",
        "url" => "https://bradfordhealth.com/employee-assistance-addiction/",
        "sameAs" => [
          "https://bradfordhealth.com/employee-assistance-addiction/"
        ]
      ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }
  }
});


// custom categories
function bp_block_categories($categories, $post)
{
  return array_merge(
    $categories,
    array(
      array(
        'slug' => 'basic',
        'title' => __('Basic'),
        'icon'  => '',
      ),
      array(
        'slug' => 'hero-featured',
        'title' => __('Hero & Featured content'),
        'icon'  => '',
      ),
      array(
        'slug' => 'content',
        'title' => __('Content'),
        'icon'  => '',
      ),
      array(
        'slug' => 'testimonials',
        'title' => __('Social Proof & Testimonials'),
        'icon'  => '',
      ),
      array(
        'slug' => 'call-to-action',
        'title' => __('Call to Action'),
        'icon'  => '',
      ),
    )
  );
}
add_filter('block_categories_all', 'bp_block_categories', 10, 2);

$GLOBALS['my_acf_blocks'] = [];
function register_blocks_from_directory($directory, $category = 'sections', $icon = 'screenoptions')
{
  if (!function_exists('acf_register_block_type')) {
    return;
  }

  $files = scandir($directory);

  foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
      $block_title = '';
      $block_description = '';
      $block_category = $category;
      $block_icon = $icon;

      $handle = fopen($directory . '/' . $file, 'r');
      if ($handle) {
        while (($line = fgets($handle)) !== false) {

          if (strpos($line, '/*') !== false) {

            while (($comment_line = fgets($handle)) !== false && strpos($comment_line, '*/') === false) {

              if (strpos($comment_line, 'Block title:') !== false) {
                $block_title = trim(str_replace('Block title:', '', $comment_line));
              }
              if (strpos($comment_line, 'Block description:') !== false) {
                $block_description = trim(str_replace('Block description:', '', $comment_line));
              }
              if (strpos($comment_line, 'Block category:') !== false) {
                $block_category = trim(str_replace('Block category:', '', $comment_line));
              }
              if (strpos($comment_line, 'Block icon:') !== false) {
                $block_icon = trim(str_replace('Block icon:', '', $comment_line));
              }
            }
            break;
          }
        }
        fclose($handle);
      }

      $block_name = pathinfo($file, PATHINFO_FILENAME);


      if (empty($block_title)) {
        $block_title = ucwords(str_replace('-', ' ', $block_name));
      }

      acf_register_block_type(array(
        'name'              => $block_name,
        'title'             => __($block_title),
        'description'       => __($block_description ?: 'Block for ' . $block_name),
        'render_template'   => $directory . '/' . $file,
        // 'render_callback'   => 'child_acf_block_render',
        'category'          => $block_category,
        'icon'              => $block_icon,
        'supports'          => [
          'align' => false,
        ],
        'keywords'          => array(),
        'example'          => array(
          'attributes' => array(
            'mode' => 'preview',
            'data' => [
              'preview_image_help' => get_stylesheet_directory_uri() . '/inc/blocks/previews/' . $block_name . '.png'
            ]
          ),
        ),
      ));

      $GLOBALS['my_acf_blocks'][] = 'acf/' . $block_name;
    }
  }
}

add_action('acf/init', function () {
  register_blocks_from_directory(get_stylesheet_directory() . '/inc/blocks');
});


add_filter('allowed_block_types_all', function ($allowed_blocks, $editor_context) {
  // Detectar el post type desde el contexto del editor
  $post_type = null;

  if (isset($editor_context->post) && $editor_context->post instanceof WP_Post) {
    $post_type = $editor_context->post->post_type;
  } elseif (!empty($editor_context->post_type)) {
    $post_type = $editor_context->post_type;
  }

  // No limitar en ediciones de patrones/reutilizables ni en el site editor
  if (in_array($post_type, ['wp_block', 'wp_template', 'wp_template_part'], true)) {
    return $allowed_blocks;
  }

  // Limitar solo en páginas, pero dejando core/block para poder crear patrones
  if ($post_type === 'page') {
    $acf_blocks = $GLOBALS['my_acf_blocks'] ?? [];

    // Necesario para que aparezca "Crear patrón" (reusable/synced)
    $required_for_patterns = [
      'core/block', // wrapper de Reusable Block (patrón sincronizado)
      'core/spacer', // Bloque espaciador
      'core/separator', // wrapper de patrones
    ];

    return array_values(array_unique(array_merge($acf_blocks, $required_for_patterns)));
  }

  return $allowed_blocks;
}, 10, 2);

add_action('enqueue_block_editor_assets', function () {
  $screen = function_exists('get_current_screen') ? get_current_screen() : null;
  if (!$screen || $screen->post_type !== 'page') {
    return;
  }

  $js = <<<JS
  wp.domReady(function () {
    if (wp.blocks && wp.blocks.setDefaultBlockName) {
      wp.blocks.setDefaultBlockName('core/group'); 
    }
    if (wp.blocks && wp.blocks.setFreeformFallbackBlockName) {
      wp.blocks.setFreeformFallbackBlockName('core/group');
    }
  });
  JS;
  wp_add_inline_script('wp-edit-post', $js);

  $css = '.block-editor-default-block-appender{display:none!important;}';
  wp_add_inline_style('wp-edit-blocks', $css);
});


add_action('enqueue_block_editor_assets', function () {
  wp_enqueue_style(
    'mis-estilos-gutenberg',
    get_stylesheet_directory_uri() . '/inc/editor/editor.css'
  );
});


function allow_svg_uploads($mimes)
{
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
}
add_filter('upload_mimes', 'allow_svg_uploads');

// Borra las funciones anteriores y usa solo esta
function prioritize_posts_in_search_simple($query)
{
  if (!is_admin() && $query->is_main_query() && $query->is_search()) {
    // Modificar la consulta para ordenar por tipo de post
    $query->set('post_type', array('post', 'page'));
    $query->set('orderby', array(
      'type' => 'ASC',
      'date' => 'DESC'
    ));

    // Hook para modificar el SQL de ordenamiento
    add_filter('posts_orderby_request', function ($orderby) {
      global $wpdb;
      if (is_search()) {
        return "CASE WHEN {$wpdb->posts}.post_type = 'post' THEN 1 ELSE 2 END, {$wpdb->posts}.post_date DESC";
      }
      return $orderby;
    });
  }
}

add_action('pre_get_posts', 'prioritize_posts_in_search_simple');
