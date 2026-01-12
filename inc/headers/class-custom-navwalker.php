<?php
// Mega_Menu_Walker: Custom Walker to generate a mega menu using a "mega" type for the top element.
class Mega_Menu_Walker extends Walker_Nav_Menu
{

    // Property to indicate if the top element should display as a mega menu item.
    private $current_top_item_is_mega = false;
    private $current_top_item_is_tabs = false;
    private $tabs_nav_output = '';
    private $tabs_content_output = '';
    private $processing_tabs = false;
    private $tab_contents = array(); // Store tab contents
    private $current_tab_id = null; // Track current tab being processed
    private $tab_depth_stack = array(); // Track depth for tab content

    // Start Level: Outputs the start of the sub-menu.
    function start_lvl(&$output, $depth = 0, $args = array())
    {
        $indent = str_repeat("\t", $depth);

        if ($depth === 0 && $this->current_top_item_is_tabs) {
            // For tabs-mega, start the tabs structure
            $output .= "\n{$indent}<div class='mega-menu-container mega-menu-container--tabs'>\n";
            $output .= "\n{$indent}\t<div class='mega-menu-row'>\n";
            $output .= "\n{$indent}\t\t<ul class='mega-menu-container__tabs-nav'>\n";
            $this->processing_tabs = true;
            $this->tabs_nav_output = '';
            $this->tabs_content_output = '';
            $this->tab_contents = array();
        } elseif ($depth === 0 && $this->current_top_item_is_mega) {
            $output .= "\n{$indent}<div class='mega-menu-container'><ul class='mega-menu-row'>\n";
        } elseif ($this->processing_tabs && $depth > 0) {
            // Handle sub-levels within tabs
            if ($this->current_tab_id && $depth === 2) {
                // Starting a column's sub-menu within a tab
                $this->tab_contents[$this->current_tab_id] .= "\t\t\t\t\t<ul class=\"sub-menu\">\n";
            }
            return;
        } else {
            $output .= "\n{$indent}<ul class='sub-menu'>\n";
        }
    }

    // End Level: Outputs the end of the sub-menu.
    function end_lvl(&$output, $depth = 0, $args = array())
    {
        $indent = str_repeat("\t", $depth);

        if ($depth === 0 && $this->current_top_item_is_tabs && $this->processing_tabs) {
            // Close tabs nav and add tabs content
            $output .= $this->tabs_nav_output;
            $output .= "{$indent}\t\t</ul>\n";
            $output .= "\n{$indent}\t\t<div class='mega-menu-container__tabs-content menu-tabs-content'>\n";

            // Build all tab contents
            $t = 0;
            foreach ($this->tab_contents as $tab_id => $tab_data) {
                $active_class = $t === 0 ? 'active' : '';
                $output .= "\t\t\t<div id=\"menu-content-{$tab_id}\" class=\"mega-menu-container__tabs-content-item {$active_class}\">\n";
                $output .= $tab_data;
                $output .= "\t\t\t</div>\n";
                $t++;
            }

            $output .= "{$indent}\t\t</div>\n";
            $output .= "{$indent}\t</div>\n";
            $output .= "{$indent}</div>\n";

            $this->processing_tabs = false;
            $this->tabs_nav_output = '';
            $this->tabs_content_output = '';
            $this->tab_contents = array();
            $this->current_tab_id = null;
        } elseif ($depth === 0 && $this->current_top_item_is_mega) {
            $output .= "{$indent}</ul></div>\n";
        } elseif ($this->processing_tabs && $depth > 0) {
            // Handle closing sub-levels within tabs
            if ($this->current_tab_id && $depth === 2) {
                // Closing a column's sub-menu within a tab
                $this->tab_contents[$this->current_tab_id] .= "\t\t\t\t\t</ul>\n";
            }
            return;
        } else {
            $output .= "{$indent}</ul>\n";
        }
    }

    // Start Element: Outputs the beginning of a menu item.
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
    {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        // Retrieve and sanitize the custom type from the meta field.
        $custom_type = get_post_meta($item->ID, '_menu_item_custom_type', true);
        $custom_type = sanitize_text_field($custom_type);

        // Define the item type based on the custom meta field.
        $type = 'default';
        if ('mega' === $custom_type) {
            $type = 'mega';
        } elseif ('col' === $custom_type) {
            $type = 'column';
        } elseif ('btn' === $custom_type) {
            $type = 'button';
        } elseif ('title' === $custom_type) {
            $type = 'title';
        } elseif ('text' === $custom_type) {
            $type = 'paragraph';
        } elseif ('html' === $custom_type) {
            $type = 'html';
        } elseif ('tabs-mega' === $custom_type) {
            $type = 'tabs-mega';
        } elseif ('single-tab' === $custom_type) {
            $type = 'single-tab';
        }
        $item->menu_item_type = $type;

        // For special elements, use the Description field for the visible text;
        // for default elements, use the Navigation Label.
        if ('default' === $type || 'button' === $type) {
            $display_text = sanitize_text_field($item->title);
        } elseif ('mega' === $type || 'tabs-mega' === $type || 'single-tab' === $type) {
            $display_text = ! empty($item->description) ? sanitize_text_field($item->description) : sanitize_text_field($item->title);
        } elseif ('html' === $type) {
            $display_text = ! empty($item->description) ? $item->description : '';
        } else {
            $display_text = ! empty($item->description) ? sanitize_text_field($item->description) : '';
        }

        // Setup classes and ID.
        $classes   = ! empty($item->classes) ? (array) $item->classes : array();

        // Add custom classes for non-default items.
        if ('default' !== $type) {
            $classes[] = 'custom-menu-item';
            $classes[] = 'custom-menu-' . $type;
        }

        // Add child position class
        $child_position = get_post_meta($item->ID, '_menu_item_child_position', true);
        if (!empty($child_position)) {
            $classes[] = 'menu-item-position-' . sanitize_html_class($child_position);
        }

        // Special handling for single-tab items
        if ('single-tab' === $type) {
            $classes[] = 'menu-item-type-tab';
        }

        $classes[] = 'menu-item-' . absint($item->ID);
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        $id_attr     = apply_filters('nav_menu_item_id', 'menu-item-' . absint($item->ID), $item, $args);
        $id_attr     = $id_attr ? ' id="' . esc_attr($id_attr) . '"' : '';

        // If this is a top-level item, check type
        if (0 === $depth) {
            $this->current_top_item_is_mega = ('mega' === $type);
            $this->current_top_item_is_tabs = ('tabs-mega' === $type);
        }

        // Handle single-tab items (children of tabs-mega)
        if ('single-tab' === $type && $depth === 1 && $this->processing_tabs) {
            // Add to tabs navigation
            $data_content = 'data-content="menu-content-' . absint($item->ID) . '"';
            $this->tabs_nav_output .= "\t\t\t<li{$id_attr}{$class_names} {$data_content}><a href=\"#\">" . esc_html($display_text) . "</a></li>\n";

            // Set current tab and initialize content storage
            $this->current_tab_id = $item->ID;
            if (!isset($this->tab_contents[$item->ID])) {
                $this->tab_contents[$item->ID] = '';
            }

            // Don't output anything to main output for single-tab items
            return;
        }

        // Handle items within tabs (columns and their children)
        if ($this->processing_tabs && $depth > 1 && $this->current_tab_id) {
            if ($depth === 2 && 'column' === $type) {
                // Start column within tab WITHOUT the <a> tag
                $this->tab_contents[$this->current_tab_id] .= "\t\t\t\t<div{$id_attr}{$class_names}>\n";

                // Add column title/description if it exists
                if (!empty($item->description)) {
                    $this->tab_contents[$this->current_tab_id] .= "\t\t\t\t\t<div class=\"mega-menu-column__title\">" . esc_html($item->description) . "</div>\n";
                }

                return;
            } elseif ($depth === 3) {
                // Items within column
                $title = ('title' === $type && !empty($item->description)) ? $item->description : $item->title;
                $url = !empty($item->url) ? $item->url : '#';
                $this->tab_contents[$this->current_tab_id] .= "\t\t\t\t\t\t<li{$id_attr}{$class_names}><a href=\"{$url}\">" . esc_html($title) . "</a></li>\n";
                return;
            }
        }

        // Handle regular menu items or items outside tabs
        if (!$this->processing_tabs || $depth === 0) {
            // If type is "column", output a <div> instead of an <li>.
            if ('column' === $type) {
                $output .= $indent . '<div' . $id_attr . $class_names . '>';

                // Add column title/description if it exists
                if (!empty($item->description)) {
                    $output .= '<div class="mega-menu-column__title">' . esc_html($item->description) . '</div>';
                }

                // Don't add any link content for column types
                return;
            } else {
                $output .= $indent . '<li' . $id_attr . $class_names . '>';
            }

            // Setup link attributes.
            $atts = array();
            $atts['title']  = ! empty($item->attr_title) ? sanitize_text_field($item->attr_title) : '';
            $atts['target'] = ! empty($item->target) ? sanitize_text_field($item->target) : '';
            $atts['rel']    = ! empty($item->xfn) ? sanitize_text_field($item->xfn) : '';
            $atts['href']   = ! empty($item->url) ? esc_url($item->url) : '';
            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (! empty($value)) {
                    $attributes .= ' ' . $attr . '="' . ('href' === $attr ? $value : esc_attr($value)) . '"';
                }
            }

            // Render content based on type (excluding column type since it returns early).
            if ('title' === $type) {
                if (! empty($item->url) && $item->url !== '#') {
                    $output .= '<a class="mega-menu-title-linkable"' . $attributes . '>' . esc_html(apply_filters('the_title', $display_text, $item->ID)) . '</a>';
                } else {
                    $output .= '<span class="mega-menu-title">' . esc_html(apply_filters('the_title', $display_text, $item->ID)) . '</span>';
                }
            } elseif ('button' === $type) {
                $output .= '<a' . $attributes . ' class="mega-menu-button">' . esc_html(apply_filters('the_title', $display_text, $item->ID)) . '</a>';
            } elseif ('paragraph' === $type) {
                $output .= '<p class="mega-menu-paragraph">' . esc_html(apply_filters('the_title', $display_text, $item->ID)) . '</p>';
            } elseif ('mega' === $type || 'tabs-mega' === $type) {
                $output .= '<a' . $attributes . ' class="mega-menu-top">' . esc_html(apply_filters('the_title', $display_text, $item->ID)) . '</a>';
            } elseif ('html' === $type) {
                $output .= '<div class="mega-menu-html">' . wp_kses_post(apply_filters('the_title', $display_text, $item->ID)) . '</div>';
            } else {
                $output .= '<a' . $attributes . '>' . esc_html(apply_filters('the_title', $display_text, $item->ID)) . '</a>';
            }
        }
    }

    // End Element: Outputs the closing tag for a menu item.
    function end_el(&$output, $item, $depth = 0, $args = array())
    {
        // Handle single-tab items
        if (isset($item->menu_item_type) && 'single-tab' === $item->menu_item_type && $depth === 1) {
            // Reset current tab tracking when single-tab ends
            $this->current_tab_id = null;
            return;
        }

        // Handle items within tabs
        if ($this->processing_tabs && $depth > 1 && isset($item->menu_item_type)) {
            if ($depth === 2 && 'column' === $item->menu_item_type && $this->current_tab_id) {
                // End column within tab
                $this->tab_contents[$this->current_tab_id] .= "\t\t\t\t</div>\n";
                return;
            } elseif ($depth === 3) {
                // Items within column are already closed in start_el
                return;
            }
        }

        // Handle regular items
        if (!$this->processing_tabs || $depth === 0) {
            if (isset($item->menu_item_type) && 'column' === $item->menu_item_type) {
                $output .= "</div>\n";
            } else {
                $output .= "</li>\n";
            }
        }
    }

    // Override display_element to handle tab content children
    public function display_element($element, &$children_elements, $max_depth, $depth, $args, &$output)
    {
        if (!$element) {
            return;
        }

        $id_field = $this->db_fields['id'];
        $id = $element->$id_field;

        // Get element type
        $custom_type = get_post_meta($element->ID, '_menu_item_custom_type', true);
        $element->menu_item_type = sanitize_text_field($custom_type);

        // Call parent method first
        parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);

        // Handle single-tab children to build tab content
        if ('single-tab' === $custom_type && $depth === 1 && isset($children_elements[$id])) {
            $tab_content = '';

            foreach ($children_elements[$id] as $child) {
                $child_type = get_post_meta($child->ID, '_menu_item_custom_type', true);

                if ('col' === $child_type) {
                    // Add column structure
                    $tab_content .= "\t\t\t\t<div id=\"menu-item-{$child->ID}\" class=\"menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children custom-menu-item custom-menu-column menu-item-{$child->ID}\"><a href=\"#\"></a>\n";
                    $tab_content .= "\t\t\t\t\t<ul class=\"sub-menu\">\n";

                    // Add column children if they exist
                    if (isset($children_elements[$child->ID])) {
                        foreach ($children_elements[$child->ID] as $grandchild) {
                            $grandchild_type = get_post_meta($grandchild->ID, '_menu_item_custom_type', true);
                            $title = ('title' === $grandchild_type && !empty($grandchild->description)) ? $grandchild->description : $grandchild->title;

                            $tab_content .= "\t\t\t\t\t\t<li id=\"menu-item-{$grandchild->ID}\" class=\"menu-item menu-item-type-custom menu-item-object-custom menu-item-{$grandchild->ID}\"><a href=\"{$grandchild->url}\">" . esc_html($title) . "</a></li>\n";
                        }
                    }

                    $tab_content .= "\t\t\t\t\t</ul>\n";
                    $tab_content .= "\t\t\t\t</div>\n";
                }
            }

            // Store the tab content
            $this->tab_contents[$element->ID] = $tab_content;

            // Remove processed children to prevent double processing
            unset($children_elements[$id]);
        }
    }
}

/**
 * Displays the select field for the element type in the menu editor.
 */
function my_nav_menu_item_custom_fields($item_id, $item, $depth, $args)
{
    $custom_type = get_post_meta($item_id, '_menu_item_custom_type', true);
    $mobile_type = get_post_meta($item_id, '_menu_item_mobile_type', true);
?>
    <p class="field-custom description description-wide">
        <label for="edit-menu-item-custom-type-<?php echo esc_attr($item_id); ?>">
            <?php _e('Desktop Element Type', 'your-text-domain'); ?><br />
            <select id="edit-menu-item-custom-type-<?php echo esc_attr($item_id); ?>"
                class="widefat code edit-menu-item-custom-type"
                name="menu-item-custom-type[<?php echo esc_attr($item_id); ?>]">
                <option value="" <?php selected($custom_type, ''); ?>><?php _e('Default', 'your-text-domain'); ?></option>
                <option value="mega" <?php selected($custom_type, 'mega'); ?>><?php _e('Mega', 'your_text_domain'); ?></option>
                <option value="tabs-mega" <?php selected($custom_type, 'tabs-mega'); ?>><?php _e('Tabs Mega', 'your_text_domain'); ?></option>
                <option value="single-tab" <?php selected($custom_type, 'single-tab'); ?>><?php _e('Single Tab', 'your_text_domain'); ?></option>
                <option value="col" <?php selected($custom_type, 'col'); ?>><?php _e('Column', 'your-text-domain'); ?></option>
                <option value="btn" <?php selected($custom_type, 'btn'); ?>><?php _e('Button', 'your-text-domain'); ?></option>
                <option value="title" <?php selected($custom_type, 'title'); ?>><?php _e('Title', 'your-text-domain'); ?></option>
                <option value="text" <?php selected($custom_type, 'text'); ?>><?php _e('Text', 'your-text-domain'); ?></option>
                <option value="html" <?php selected($custom_type, 'html'); ?>><?php _e('Raw HTML', 'your-text-domain'); ?></option>
            </select>
        </label>
    </p>
    <p class="field-custom description description-wide">
        <label for="edit-menu-item-mobile-type-<?php echo esc_attr($item_id); ?>">
            <?php _e('Mobile Element Type', 'your-text-domain'); ?><br />
            <select id="edit-menu-item-mobile-type-<?php echo esc_attr($item_id); ?>"
                class="widefat code edit-menu-item-mobile-type"
                name="menu-item-mobile-type[<?php echo esc_attr($item_id); ?>]">
                <option value="" <?php selected($mobile_type, ''); ?>><?php _e('Default', 'your-text-domain'); ?></option>
                <option value="featured" <?php selected($mobile_type, 'featured'); ?>><?php _e('Featured', 'your-text-domain'); ?></option>
                <option value="hidden" <?php selected($mobile_type, 'hidden'); ?>><?php _e('Hidden', 'your-text-domain'); ?></option>
            </select>
        </label>
    </p>
    <p class="field-custom description description-wide">
        <label for="edit-menu-item-child-position-<?php echo esc_attr($item_id); ?>">
            <?php _e('Child Position', 'your-text-domain'); ?><br />
            <select id="edit-menu-item-child-position-<?php echo esc_attr($item_id); ?>"
                class="widefat code edit-menu-item-child-position"
                name="menu-item-child-position[<?php echo esc_attr($item_id); ?>]">
                <option value="" <?php selected(get_post_meta($item_id, '_menu_item_child_position', true), ''); ?>><?php _e('Default', 'your-text-domain'); ?></option>
                <option value="left" <?php selected(get_post_meta($item_id, '_menu_item_child_position', true), 'left'); ?>><?php _e('Left', 'your-text-domain'); ?></option>
                <option value="right" <?php selected(get_post_meta($item_id, '_menu_item_child_position', true), 'right'); ?>><?php _e('Right', 'your-text-domain'); ?></option>
                <option value="center-parent" <?php selected(get_post_meta($item_id, '_menu_item_child_position', true), 'center-parent'); ?>><?php _e('Center - Based on parent', 'your-text-domain'); ?></option>
                <option value="center-window" <?php selected(get_post_meta($item_id, '_menu_item_child_position', true), 'center-window'); ?>><?php _e('Center - Based on Window', 'your-text-domain'); ?></option>
            </select>
        </label>
    </p>
<?php
}

add_action('wp_nav_menu_item_custom_fields', 'my_nav_menu_item_custom_fields', 10, 4);

/**
 * Saves the custom field when updating the menu.
 */
function my_update_nav_menu_item_custom($menu_id, $menu_item_db_id)
{
    // Save element type
    if (isset($_POST['menu-item-custom-type'][$menu_item_db_id])) {
        $custom_type = sanitize_text_field(wp_unslash($_POST['menu-item-custom-type'][$menu_item_db_id]));
        update_post_meta($menu_item_db_id, '_menu_item_custom_type', $custom_type);
    } else {
        delete_post_meta($menu_item_db_id, '_menu_item_custom_type');
    }

    // Save mobile element type
    if (isset($_POST['menu-item-mobile-type'][$menu_item_db_id])) {
        $mobile_type = sanitize_text_field(wp_unslash($_POST['menu-item-mobile-type'][$menu_item_db_id]));
        update_post_meta($menu_item_db_id, '_menu_item_mobile_type', $mobile_type);
    } else {
        delete_post_meta($menu_item_db_id, '_menu_item_mobile_type');
    }

    // Save child position
    if (isset($_POST['menu-item-child-position'][$menu_item_db_id])) {
        $child_position = sanitize_text_field(wp_unslash($_POST['menu-item-child-position'][$menu_item_db_id]));
        update_post_meta($menu_item_db_id, '_menu_item_child_position', $child_position);
    } else {
        delete_post_meta($menu_item_db_id, '_menu_item_child_position');
    }
}
add_action('wp_update_nav_menu_item', 'my_update_nav_menu_item_custom', 10, 2);

/**
 * Optional: Hide unused fields in admin for cleaner UI.
 */
function hide_menu_admin_fields()
{
    echo '<style>
        .field-move-combo.description-group {
            display: none;
        }
    </style>';
}
add_action('admin_head', 'hide_menu_admin_fields');


/**
 * Mobile_Menu_Walker: Custom Walker for mobile navigation with featured items grouping at any depth
 */
class Mobile_Menu_Walker extends Walker_Nav_Menu
{
    private $featured_items = array();
    private $featured_children = array();
    private $featured_stack = array();
    private $item_depth_map = array(); // Map item ID to depth

    /**
     * Starts the list before the elements are added.
     */
    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $current_featured = $this->get_current_featured_context($depth);

        if ($current_featured) {
            if (!isset($this->featured_children[$current_featured])) {
                $this->featured_children[$current_featured] = '';
            }
            $this->featured_children[$current_featured] .= "\n{$indent}<ul class='sub-menu mobile-sub-menu'>\n";
        } else {
            $output .= "\n{$indent}<ul class='sub-menu mobile-sub-menu'>\n";
        }
    }

    /**
     * Ends the list of after the elements are added.
     */
    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $current_featured = $this->get_current_featured_context($depth);

        if ($current_featured) {
            $this->featured_children[$current_featured] .= "{$indent}</ul>\n";
        } else {
            $output .= "{$indent}</ul>\n";
        }

        // Clean stack when closing a level
        if (isset($this->featured_stack[$depth])) {
            unset($this->featured_stack[$depth]);
        }
    }

    /**
     * Starts the element output.
     */
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        // Store item depth for later reference
        $this->item_depth_map[$item->ID] = $depth;

        // Get custom types
        $custom_type = get_post_meta($item->ID, '_menu_item_custom_type', true);
        $mobile_type = get_post_meta($item->ID, '_menu_item_mobile_type', true);
        $custom_type = sanitize_text_field($custom_type);
        $mobile_type = sanitize_text_field($mobile_type);

        // Define element type
        $type = 'default';
        if ('col' === $custom_type) {
            $type = 'column';
        } elseif ('btn' === $custom_type) {
            $type = 'button';
        } elseif ('title' === $custom_type) {
            $type = 'title';
        } elseif ('text' === $custom_type) {
            $type = 'paragraph';
        } elseif ('html' === $custom_type) {
            $type = 'html';
        }
        $item->menu_item_type = $type;

        // Determine display text
        if ('default' === $type || 'button' === $type) {
            $display_text = sanitize_text_field($item->title);
        } elseif ('html' === $type) {
            $display_text = !empty($item->description) ? $item->description : '';
        } else {
            $display_text = !empty($item->description) ? sanitize_text_field($item->description) : sanitize_text_field($item->title);
        }

        // Setup classes
        $classes = !empty($item->classes) ? (array) $item->classes : array();

        if ('default' !== $type) {
            $classes[] = 'custom-menu-item';
            $classes[] = 'custom-menu-' . $type;
        }

        if ('featured' === $mobile_type) {
            $classes[] = 'mobile-featured-item';
            $classes[] = 'mobile-featured-item-depth-' . $depth;
        }

        // Add hidden class for mobile hidden elements
        if ('hidden' === $mobile_type) {
            $classes[] = 'mobile-hidden-item';
        }

        $classes[] = 'menu-item-' . absint($item->ID);
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $id_attr = apply_filters('nav_menu_item_id', 'menu-item-' . absint($item->ID), $item, $args);
        $id_attr = $id_attr ? ' id="' . esc_attr($id_attr) . '"' : '';

        // Check if this item is featured
        $is_featured = ('featured' === $mobile_type);

        if ($is_featured) {
            // Get parent featured context BEFORE updating stack
            $parent_featured = $this->get_current_featured_context($depth - 1);

            // Add to featured stack at this depth
            $this->featured_stack[$depth] = $item->ID;

            // Store featured item data
            if (!isset($this->featured_items[$item->ID])) {
                $this->featured_items[$item->ID] = array(
                    'item' => $item,
                    'id_attr' => $id_attr,
                    'class_names' => $class_names,
                    'display_text' => $display_text,
                    'depth' => $depth,
                    'parent_featured' => $parent_featured
                );
            }

            // Don't output yet, featured items are rendered in custom structure
            return;
        }

        // Check if we're inside a featured context
        $current_featured = $this->get_current_featured_context($depth - 1);

        if ($current_featured) {
            // Store in featured children buffer
            if (!isset($this->featured_children[$current_featured])) {
                $this->featured_children[$current_featured] = '';
            }

            $indent = str_repeat("\t", $depth);

            if ('column' === $type) {
                $this->featured_children[$current_featured] .= $indent . '<div' . $id_attr . $class_names . '>';
                if (!empty($item->description)) {
                    $this->featured_children[$current_featured] .= '<div class="mobile-menu-column__title">' . esc_html($item->description) . '</div>';
                }
            } else {
                $this->featured_children[$current_featured] .= $indent . '<li' . $id_attr . $class_names . '>';
                $this->featured_children[$current_featured] .= $this->render_item_content($item, $type, $display_text);
            }
        } else {
            // Normal output
            $indent = str_repeat("\t", $depth);

            if ('column' === $type) {
                $output .= $indent . '<div' . $id_attr . $class_names . '>';
                if (!empty($item->description)) {
                    $output .= '<div class="mobile-menu-column__title">' . esc_html($item->description) . '</div>';
                }
            } else {
                $output .= $indent . '<li' . $id_attr . $class_names . '>';
                $output .= $this->render_item_content($item, $type, $display_text);
            }
        }
    }

    /**
     * Ends the element output.
     */
    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $mobile_type = get_post_meta($item->ID, '_menu_item_mobile_type', true);
        $type = isset($item->menu_item_type) ? $item->menu_item_type : 'default';

        // If it's a featured item, just return (stack cleanup happens in end_lvl)
        if ('featured' === $mobile_type) {
            return;
        }

        // Check if we're inside a featured context
        $current_featured = $this->get_current_featured_context($depth - 1);

        if ($current_featured) {
            if ('column' === $type) {
                $this->featured_children[$current_featured] .= "</div>\n";
            } else {
                $this->featured_children[$current_featured] .= "</li>\n";
            }
        } else {
            if ('column' === $type) {
                $output .= "</div>\n";
            } else {
                $output .= "</li>\n";
            }
        }
    }

    /**
     * Get current featured context for a given depth
     */
    private function get_current_featured_context($check_depth)
    {
        // Look for the nearest featured item at or before this depth
        for ($d = $check_depth; $d >= 0; $d--) {
            if (isset($this->featured_stack[$d])) {
                return $this->featured_stack[$d];
            }
        }
        return null;
    }

    /**
     * Render item content based on type
     */
    private function render_item_content($item, $type, $display_text)
    {
        $atts = array();
        $atts['title'] = !empty($item->attr_title) ? sanitize_text_field($item->attr_title) : '';
        $atts['target'] = !empty($item->target) ? sanitize_text_field($item->target) : '';
        $atts['rel'] = !empty($item->xfn) ? sanitize_text_field($item->xfn) : '';
        $atts['href'] = !empty($item->url) ? esc_url($item->url) : '#';

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $attributes .= ' ' . $attr . '="' . ('href' === $attr ? $value : esc_attr($value)) . '"';
            }
        }

        $content = '';

        switch ($type) {
            case 'title':
                if (!empty($item->url) && $item->url !== '#') {
                    $content = '<a class="mobile-menu-title-linkable"' . $attributes . '>' . esc_html($display_text) . '</a>';
                } else {
                    $content = '<span class="mobile-menu-title">' . esc_html($display_text) . '</span>';
                }
                break;

            case 'button':
                $content = '<a' . $attributes . ' class="mobile-menu-button">' . esc_html($display_text) . '</a>';
                break;

            case 'paragraph':
                $content = '<p class="mobile-menu-paragraph">' . esc_html($display_text) . '</p>';
                break;

            case 'html':
                $content = '<div class="mobile-menu-html">' . wp_kses_post($display_text) . '</div>';
                break;

            default:
                $content = '<a' . $attributes . '>' . esc_html($display_text) . '</a>';
                break;
        }

        return $content;
    }

    /**
     * Override walk to generate custom structure
     */
    public function walk($elements, $max_depth, ...$args)
    {
        $output = '';

        // First pass: collect and organize items
        $normal_output = parent::walk($elements, $max_depth, ...$args);

        // Build the mobile menu structure
        $output .= "<div class='mobile-menu-wrapper'>\n";
        $output .= "\t<div class='mobile-menu-main-view'>\n";

        // Add header top nav
        $output .= "\t\t<div class='header__top-nav block bg-gray-200 px-4'>\n";
        $output .= "\t\t\t<div class='container'>\n";
        $output .= "\t\t\t\t<nav>\n";
        $output .= "\t\t\t\t\t<ul class='flex items-center'>\n";
        $output .= "\t\t\t\t\t\t<li class='list-none ml-0 flex-1'>\n";
        $output .= "\t\t\t\t\t\t\t<a href='#' class='py-2 flex flex-col items-center gap-2 bg-primary-200'>\n";
        $output .= "\t\t\t\t\t\t\t\t<img src='" . get_stylesheet_directory_uri() . "/inc/images/red-oak-logo.png' class='h-6 w-auto' alt='Red Oak Logo'>\n";
        $output .= "\t\t\t\t\t\t\t\t<span class='text-xs font-medium'>Men's Rehab Treatment</span>\n";
        $output .= "\t\t\t\t\t\t\t</a>\n";
        $output .= "\t\t\t\t\t\t</li>\n";
        $output .= "\t\t\t\t\t\t<li class='list-none ml-0 flex-1'>\n";
        $output .= "\t\t\t\t\t\t\t<a href='#' class='py-2 flex flex-col items-center gap-2'>\n";
        $output .= "\t\t\t\t\t\t\t\t<img src='" . get_stylesheet_directory_uri() . "/inc/images/willows-logo.png' class='h-5 w-auto' alt='The Willows'>\n";
        $output .= "\t\t\t\t\t\t\t\t<span class='text-xs font-medium'>Women's Rehab Treatment</span>\n";
        $output .= "\t\t\t\t\t\t\t</a>\n";
        $output .= "\t\t\t\t\t\t</li>\n";
        $output .= "\t\t\t\t\t</ul>\n";
        $output .= "\t\t\t\t</nav>\n";
        $output .= "\t\t\t</div>\n";
        $output .= "\t\t</div>\n";

        // Get ONLY top-level featured (depth 0 with no parent)
        $top_level_featured = $this->featured_items;

        // Top-level featured section
        if (!empty($top_level_featured)) {
            $output .= "\t\t<div class='mobile-menu-featured'>\n";
            $output .= "\t\t\t <div class='mobile-menu-featured__title'>Our Treatments offering</div>\n";
            $output .= "\t\t\t<ul class='mobile-menu-featured__list'>\n";

            foreach ($top_level_featured as $item_id => $featured) {
                $item = $featured['item'];
                $output .= "\t\t\t\t<li" . $featured['id_attr'] . $featured['class_names'] . " data-target='featured-content-" . absint($item_id) . "'>";
                $output .= "<a href='#'>" . esc_html($featured['display_text']) . "</a>";
                $output .= "</li>\n";
            }

            $output .= "\t\t\t</ul>\n";
            $output .= "\t\t</div>\n";
        }

        // Normal items section
        $output .= "\t\t<div class='mobile-menu-normal'>\n";
        $output .= "\t\t\t<ul class='mobile-menu-normal__list'>\n";
        $output .= $normal_output;
        $output .= "\t\t\t</ul>\n";
        $output .= "\t\t</div>\n";

        $output .= "\t</div>\n"; // End main view

        // Secondary view with ALL featured children (including nested featured)
        if (!empty($this->featured_items)) {
            $output .= "\t<div class='mobile-menu-secondary-view'>\n";
            $output .= "\t\t<a class='mobile-menu-secondary-view__back'>Back to Menu</a>\n";


            foreach ($this->featured_items as $item_id => $featured_data) {
                $output .= "\t\t<div class='mobile-menu-featured-children mobile-menu-featured-children-depth-" . $featured_data['depth'] . "' id='featured-content-" . absint($item_id) . "'>\n";
                $output .= "\t\t<div class='mobile-menu-secondary-view__title'>" . esc_html($featured_data['display_text']) . "</div>\n";
                // Get ALL featured children of this item (direct children only)
                $nested_featured = array_filter($this->featured_items, function ($item) use ($item_id) {
                    return isset($item['parent_featured']) && $item['parent_featured'] === $item_id;
                });

                // Add featured section for nested featured items
                if (!empty($nested_featured)) {
                    $output .= "\t\t\t<div class='mobile-menu-featured mobile-menu-featured--nested'>\n";
                    $output .= "\t\t\t\t<ul class='mobile-menu-featured__list'>\n";

                    foreach ($nested_featured as $nested_id => $nested_data) {
                        $output .= "\t\t\t\t\t<li" . $nested_data['id_attr'] . $nested_data['class_names'] . " data-target='featured-content-" . absint($nested_id) . "'>";
                        $output .= "<a href='#'>" . esc_html($nested_data['display_text']) . "</a>";
                        $output .= "</li>\n";
                    }

                    $output .= "\t\t\t\t</ul>\n";
                    $output .= "\t\t\t</div>\n";
                }

                // Add normal children if they exist (non-featured items)
                if (isset($this->featured_children[$item_id]) && !empty($this->featured_children[$item_id])) {

                    $output .= "\t\t\t\t<ul class='mobile-menu-featured-children__list'>\n";
                    $output .= $this->featured_children[$item_id];
                    $output .= "\t\t\t\t</ul>\n";
                }

                $output .= "\t\t</div>\n";
            }

            $output .= "\t</div>\n"; // End secondary view
        }

        $output .= "</div>\n"; // End wrapper

        return $output;
    }
}
