<?php

class Custom_Recent_Posts_Widget extends WP_Widget {

    // Constructor
    public function __construct() {
        parent::__construct(
            'custom_recent_posts', // Base ID
            'Custom Recent Posts', // Name
            array(
                'description' => 'A recent posts widget with featured images',
                'classname' => 'custom-recent-posts-widget',
            )
        );
    }

    // Widget Frontend Display
    public function widget($args, $instance) {
        // Extract widget arguments
        extract($args);

        // Widget settings
        $title = apply_filters('widget_title', $instance['title'] ?? 'Recent Posts');
        $number_of_posts = $instance['number_of_posts'] ?? 5;
        $show_date = $instance['show_date'] ?? false;
        $sticky_sidebar = $instance['sticky_sidebar'] ?? false;
        
        // Add sticky class if enabled
        $widget_class = $sticky_sidebar ? ' sticky-widget' : '';

        // Start widget output
        echo str_replace('class="', 'class="' . $widget_class . ' ', $before_widget);
        echo $before_title . esc_html($title) . $after_title;

        // Query recent posts
        $query_args = array(
            'post_type' => 'post',
            'posts_per_page' => $number_of_posts,
            'post_status' => 'publish',
            'ignore_sticky_posts' => true,
        );

        // Exclude current post if on single post page
        if (is_single()) {
            $query_args['post__not_in'] = array(get_queried_object_id());
        }

        $recent_posts = new WP_Query($query_args);

        if ($recent_posts->have_posts()) :
            echo '<ul class="custom-recent-posts">';
            
            while ($recent_posts->have_posts()) : $recent_posts->the_post();
                ?>
                <li class="recent-post-item">
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>" class="recent-post-thumbnail">
                            <?php the_post_thumbnail('thumbnail', array('class' => 'recent-post-image')); ?>
                        </a>
                    <?php endif; ?>
                    
                    <div class="recent-post-content">
                        <a href="<?php the_permalink(); ?>" class="recent-post-title">
                            <?php 
                            // Truncate title to 50 characters
                            $title = get_the_title();
                            echo (strlen($title) > 50) ? substr($title, 0, 60) . '...' : $title; 
                            ?>
                        </a>
                        
                        <?php if ($show_date) : ?>
                            <span class="recent-post-date">
                                <?php echo get_the_date(); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </li>
                <?php
            endwhile;
            
            echo '</ul>';
            
            // Reset post data
            wp_reset_postdata();
        else :
            echo '<p>No recent posts found.</p>';
        endif;

        echo $after_widget;
    }

    // Widget Backend Form
    public function form($instance) {
        // Retrieve existing values or set defaults
        $title = $instance['title'] ?? 'Recent Posts';
        $number_of_posts = $instance['number_of_posts'] ?? 5;
        $show_date = $instance['show_date'] ?? false;
        $sticky_sidebar = $instance['sticky_sidebar'] ?? false;
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title:</label>
            <input class="widefat" 
                   id="<?php echo $this->get_field_id('title'); ?>" 
                   name="<?php echo $this->get_field_name('title'); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('number_of_posts'); ?>">Number of Posts:</label>
            <input class="widefat" 
                   id="<?php echo $this->get_field_id('number_of_posts'); ?>" 
                   name="<?php echo $this->get_field_name('number_of_posts'); ?>" 
                   type="number" 
                   min="1" 
                   max="10" 
                   value="<?php echo esc_attr($number_of_posts); ?>">
        </p>
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   <?php checked($show_date, true); ?> 
                   id="<?php echo $this->get_field_id('show_date'); ?>" 
                   name="<?php echo $this->get_field_name('show_date'); ?>" />
            <label for="<?php echo $this->get_field_id('show_date'); ?>">Show Date</label>
        </p>
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   <?php checked($sticky_sidebar, true); ?> 
                   id="<?php echo $this->get_field_id('sticky_sidebar'); ?>" 
                   name="<?php echo $this->get_field_name('sticky_sidebar'); ?>" />
            <label for="<?php echo $this->get_field_id('sticky_sidebar'); ?>">Make Sticky on Scroll</label>
        </p>
        <?php
    }

    // Save widget settings
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? 
            sanitize_text_field($new_instance['title']) : 'Recent Posts';
        $instance['number_of_posts'] = (!empty($new_instance['number_of_posts'])) ? 
            intval($new_instance['number_of_posts']) : 5;
        $instance['show_date'] = !empty($new_instance['show_date']) ? true : false;
        $instance['sticky_sidebar'] = !empty($new_instance['sticky_sidebar']) ? true : false;
        return $instance;
    }
}

// Register the widget
function register_custom_recent_posts_widget() {
    register_widget('Custom_Recent_Posts_Widget');
}
add_action('widgets_init', 'register_custom_recent_posts_widget');

// Optional: Add CSS for the widget
function custom_recent_posts_widget_styles() {
    ?>
    <style>
        .custom-recent-posts {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .recent-post-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .recent-post-thumbnail {
            margin-right: 15px;
            flex-shrink: 0;
        }
        .recent-post-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
        .recent-post-content {
            flex-grow: 1;
        }
        .recent-post-title {
            display: block;
            font-weight: bold;
            text-decoration: none;
            color: #333;
        }
        .recent-post-date {
            display: block;
            color: #777;
            font-size: 0.8em;
        }
        /* Sticky widget styles with additional spacing */
        .sticky-widget {
            position: sticky;
            top: 50px; /* Increased space from top for admin bar + extra space */
            padding-top: 15px; /* Add padding inside the widget when sticky */
            margin-bottom: 30px; /* Add space at bottom */
            transition: padding 0.3s ease; /* Smooth transition for padding change */
        }
        
        /* Add extra padding to the inner content when sticky */
        .sticky-widget .custom-recent-posts {
            padding: 0 5px;
        }
        
        /* Adjust for logged out users */
        body:not(.logged-in) .sticky-widget {
            top: 30px; /* Space from top for non-admin users */
        }
        
        /* For mobile, we might want to disable the sticky behavior or adjust spacing */
        @media (max-width: 782px) {
            .sticky-widget {
                position: static;
                padding-top: 0;
            }
        }
        
        /* Add more space after the last item in the sticky widget */
        .sticky-widget .recent-post-item:last-child {
            margin-bottom: 20px;
        }
    </style>
    <?php
}
add_action('wp_head', 'custom_recent_posts_widget_styles');