<?php

require_once get_stylesheet_directory() . '/inc/headers/class-custom-navwalker.php';

add_filter('wp_setup_nav_menu_item', function ($menu_item) {
    $custom_type = get_post_meta($menu_item->ID, '_menu_item_custom_type', true);

    // Si es un campo de tipo html, no sanitizamos la descripción
    if ($custom_type === 'html') {
        $raw_description = get_post_field('post_content', $menu_item->ID);
        $menu_item->description = $raw_description;
    }

    return $menu_item;
});

/*--------------------------------------------------------------
# Enqueue JavaScript files from js/ directory
--------------------------------------------------------------*/
function framework_child_enqueue_scripts()
{

    $theme_dir = get_stylesheet_directory_uri();


    wp_register_style('swiper-bundle', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css', false, false);
    wp_enqueue_style('swiper-bundle');

    wp_register_script('swiper-bundle', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', false, '8', true);
    wp_enqueue_script('swiper-bundle', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', false, '8');
    wp_enqueue_script('lightgallery', $theme_dir . '/inc/js/light-gallery.js', array('jquery'));
    wp_enqueue_script('framework-child-main', $theme_dir . '/inc/js/custom-scripts.js', array('jquery'));
}
add_action('wp_enqueue_scripts', 'framework_child_enqueue_scripts', 20);


add_action('after_setup_theme', 'child_unregister_menu1', 11);
function child_unregister_menu1()
{
    unregister_nav_menu('menu-1');
}
/*--------------------------------------------------------------
# Menus Registration
--------------------------------------------------------------*/
function trinity_manage_menus()
{
    // Register new menus
    register_nav_menus(array(
        'main-menu' => __('Primary Menu', 'textdomain'),
        'footer-menu' => __('Footer Menu 1', 'textdomain'),
        'footer-menu-2' => __('Footer Menu 2', 'textdomain'),
        'footer-menu-3' => __('Footer Menu 3', 'textdomain'),
        'legal-menu' => __('Legal Menu', 'textdomain'),
    ));
}
add_action('after_setup_theme', 'trinity_manage_menus');

/*--------------------------------------------------------------
# Options Page Additional Scripts
--------------------------------------------------------------*/
function insert_header_scripts()
{

    if (is_admin()) {
        return;
    }

    if (function_exists('get_field')) {
        $scripts = get_field('header_scripts', 'option');
        if ($scripts) {
            echo $scripts;
        }
    }
}
add_action('wp_head', 'insert_header_scripts', 10);

function insert_footer_scripts()
{

    if (is_admin()) {
        return;
    }

    if (function_exists('get_field')) {
        $scripts = get_field('footer_scripts', 'option');
        if ($scripts) {
            echo $scripts;
        }
    }
}
add_action('wp_footer', 'insert_footer_scripts', 10);

/*--------------------------------------------------------------
# Enable excerpt support for pages
--------------------------------------------------------------*/
function add_excerpt_support_for_pages()
{
    add_post_type_support('page', 'excerpt');
}
add_action('init', 'add_excerpt_support_for_pages');



/*--------------------------------------------------------------
# Defer Gutenberg CSS - Simplificado
--------------------------------------------------------------*/
function defer_gutenberg_css()
{
    if (is_admin())
        return;

    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');

    add_action('wp_footer', function () {
?>
        <script>
            window.addEventListener('load', function() {
                var links = [
                    '<?php echo includes_url('/css/dist/block-library/style.min.css'); ?>?ver=<?php echo get_bloginfo('version'); ?>',
                    '<?php echo includes_url('/css/dist/block-library/theme.min.css'); ?>?ver=<?php echo get_bloginfo('version'); ?>'
                ];

                links.forEach(function(href) {
                    var link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = href;
                    document.head.appendChild(link);
                });
            });
        </script>
    <?php
    }, 999);
}
add_action('wp_enqueue_scripts', 'defer_gutenberg_css', 100);



/*--------------------------------------------------------------
 * Optimize Google Fonts loading for Open Sans
--------------------------------------------------------------*/
function optimize_google_fonts_loading()
{
    // Google Fonts URL including display=swap for font-display optimization
    $gf_url = '//fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap';
    ?>
    <!-- Preconnect to Google Fonts domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Preload the stylesheet, swap to rel=stylesheet on load -->
    <link rel="preload" as="style" href="<?php echo esc_url($gf_url); ?>"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="<?php echo esc_url($gf_url); ?>">
    </noscript>
<?php
}
add_action('wp_head', 'optimize_google_fonts_loading', 99);

/*--------------------------------------------------------------
 * Optimize local font loading from child theme (deferred)
--------------------------------------------------------------*/
function optimize_local_fonts_loading()
{
    $font_path = get_stylesheet_directory_uri() . '/inc/css/fonts/';
?>

    <!-- Preload font file with async stylesheet trick -->
    <link rel="preload" href="<?php echo esc_url($font_path); ?>8621bettergrade.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Inline font-face definition -->
    <link rel="preload" as="style" href="#" onload="
        (function(){
            var style = document.createElement('style');
            style.innerHTML = `
                @font-face {
                    font-family: 'bettergrade';
                    src: url('<?php echo esc_url($font_path); ?>8621bettergrade.woff2') format('woff2');
                    font-weight: normal;
                    font-style: normal;
                    font-display: swap;
                    -webkit-font-smoothing: antialiased;
                    -moz-osx-font-smoothing: grayscale;
                }
            `;
            document.head.appendChild(style);
        })();
        this.onload=null;this.rel='stylesheet';
    ">

<?php
}
add_action('wp_head', 'optimize_local_fonts_loading', 99);

/*--------------------------------------------------------------
# Regiser Sidebars
--------------------------------------------------------------*/
function base_register_footer_sidebars()
{

    register_sidebar(array(
        'name' => __('Footer Brand Sidebar', 'base'),
        'id' => 'footer-brand-sidebar',
        'description' => __('Widgets in this area will be shown in the footer brand column.', 'base'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '',
        'after_title' => '',
    ));

    register_sidebar(array(
        'name' => __('Footer Navigation Sidebar', 'base'),
        'id' => 'footer-navigation-sidebar',
        'description' => __('Widgets in this area will be shown in the footer navigation column.', 'base'),
        'before_widget' => '<div class="footer-section %2$s">',
        'after_widget' => '</div>',
        'before_title' => '',
        'after_title' => '',
    ));

    register_sidebar(array(
        'name' => __('Page Right Sidebar', 'base'),
        'id' => 'right-sidebar',
        'description' => __('Widgets in this area will be shown in internal pages with "Right Sidebar" template.', 'base'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '',
        'after_title' => '',
    ));

    register_sidebar(array(
        'name' => __('Right Sidebar page Footer', 'base'),
        'id' => 'right-sidebar-footer',
        'description' => __('Widgets in this area will be shown in internal pages with "Right Sidebar" template.', 'base'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '',
        'after_title' => '',
    ));

    register_sidebar(array(
        'name' => __('Single Post Right Sidebar', 'base'),
        'id' => 'post-right-sidebar',
        'description' => __('Widgets in this area will be shown in internal pages with "Right Sidebar" template.', 'base'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '',
        'after_title' => '',
    ));

    register_sidebar(array(
        'name' => __('Single Post header', 'base'),
        'id' => 'post-header-sidebar',
        'description' => __('Widgets in this area will be shown in internal pages with "Right Sidebar" template.', 'base'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '',
        'after_title' => '',
    ));
}
add_action('widgets_init', 'base_register_footer_sidebars');

require_once get_stylesheet_directory() . '/inc/widgets/recent-post-widget.php';
require_once get_stylesheet_directory() . '/inc/widgets/page-menu-widget.php';
require_once get_stylesheet_directory() . '/inc/widgets/sidebar-head-widget.php';

function hex_to_rgba($hex, $alpha = 0.7)
{
    $hex = str_replace("#", "", $hex);
    if (strlen($hex) === 3) {
        $r = hexdec(str_repeat($hex[0], 2));
        $g = hexdec(str_repeat($hex[1], 2));
        $b = hexdec(str_repeat($hex[2], 2));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    return "rgba($r, $g, $b, $alpha)";
}
