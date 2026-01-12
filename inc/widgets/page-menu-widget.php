<?php

class Page_Category_Menu_Widget extends WP_Widget
{

  public function __construct()
  {
    parent::__construct(
      'page_category_menu_widget',
      __('Page Category Menu', 'textdomain'),
      array(
        'description' => __('Displays a menu based on ACF sidebar_menu field', 'textdomain'),
      )
    );
  }

  public function widget($args, $instance)
  {
    $menu_id = null;
    $acf_title = '';

    // Verificar si estamos en una página y obtener el menú de la página
    if (is_page() || is_single()) {
      $menu_id = get_field('sidebar_menu', get_the_ID());
      $acf_title = get_field('sidebar_menu_title', get_the_ID());
    }

    // Si no hay menú de página o no estamos en una página, usar el menú por defecto
    if (empty($menu_id)) {
      $menu_id = get_field('default_sidebar_menu', 'option');

      // También obtener el título por defecto si no hay título de página
      if (empty($acf_title)) {
        $acf_title = get_field('default_sidebar_menu_title', 'option');
      }
    }

    // Si aún no hay ID de menú, no mostrar nada
    if (empty($menu_id)) {
      return;
    }

    // Verificar si el menú existe
    $menu = wp_get_nav_menu_object($menu_id);

    if (!$menu) {
      return; // No mostrar nada si el menú no existe
    }

    echo $args['before_widget'];

    // Obtener el título desde diferentes fuentes
    $widget_title = !empty($instance['title']) ? $instance['title'] : '';
    $menu_title = $menu->name; // Título del menú

    // Priorizar el título de ACF, luego el del menú, luego el del widget
    $final_title = !empty($acf_title) ? $acf_title : (!empty($menu_title) ? $menu_title : $widget_title);

    if (!empty($final_title)) {
      echo '<h5 class="uppercase text-secondary-700 text-base">' . apply_filters('widget_title', $final_title) . '</h5>';
    }

    // Mostrar el menú
    wp_nav_menu(array(
      'menu' => $menu->term_id,
      'container' => 'nav',
      'container_class' => 'page-category-menu',
      'menu_class' => 'page-category-menu-list',
      'fallback_cb' => false,
      'depth' => isset($instance['depth']) ? $instance['depth'] : 0,
    ));

    echo $args['after_widget'];
  }

  public function form($instance)
  {
    $title = !empty($instance['title']) ? $instance['title'] : '';
    $depth = !empty($instance['depth']) ? $instance['depth'] : 0;
?>
    <p>
      <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
        <?php _e('Title (fallback if ACF title is empty):', 'textdomain'); ?>
      </label>
      <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
        name="<?php echo esc_attr($this->get_field_name('title')); ?>"
        type="text" value="<?php echo esc_attr($title); ?>">
    </p>
    <p>
      <label for="<?php echo esc_attr($this->get_field_id('depth')); ?>">
        <?php _e('Menu Depth (0 = all levels):', 'textdomain'); ?>
      </label>
      <select class="widefat" id="<?php echo esc_attr($this->get_field_id('depth')); ?>"
        name="<?php echo esc_attr($this->get_field_name('depth')); ?>">
        <option value="0" <?php selected($depth, 0); ?>><?php _e('All levels', 'textdomain'); ?></option>
        <option value="1" <?php selected($depth, 1); ?>><?php _e('1 level', 'textdomain'); ?></option>
        <option value="2" <?php selected($depth, 2); ?>><?php _e('2 levels', 'textdomain'); ?></option>
        <option value="3" <?php selected($depth, 3); ?>><?php _e('3 levels', 'textdomain'); ?></option>
      </select>
    </p>
    <p>
      <small><?php _e('This widget displays a menu based on the page selected menu or default site menu', 'textdomain'); ?></small>
    </p>
<?php
  }

  public function update($new_instance, $old_instance)
  {
    $instance = array();
    $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
    $instance['depth'] = (!empty($new_instance['depth'])) ? absint($new_instance['depth']) : 0;
    return $instance;
  }
}

// Registrar el widget
function register_page_category_menu_widget()
{
  register_widget('Page_Category_Menu_Widget');
}
add_action('widgets_init', 'register_page_category_menu_widget');
