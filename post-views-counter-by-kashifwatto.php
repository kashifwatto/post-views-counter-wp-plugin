<?php
/*
 * Plugin Name:       Post Views Counter By Kashif Watto
 * Description:       Counts how many times each post is viewed and displays the view count.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            kashif watto
 * Author URI:        https://kashifwatto.com/
 * Text Domain:       post-views-counter-by-kashifwatto
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Register post meta for storing view count.
 */

// include settings page
include_once plugin_dir_path(__FILE__) . 'includes/post-views-settings-page.php';


function spvc_register_post_meta()
{
    register_post_meta(
        'post',              // Only for posts (you can change to 'any' if needed)
        '_spvc_views',       // Meta key
        array(
            'type' => 'integer',
            'single' => true,
            'show_in_rest' => true,
            'default' => 0,
            'auth_callback' => function () {
                // Only allow users who can edit posts to update this meta via REST
                return current_user_can('edit_posts');
            },
        )
    );
}
add_action('init', 'spvc_register_post_meta');

/**
 * Get view count for a post.
 *
 * @param int|null $post_id
 * @return int
 */
function spvc_get_post_views($post_id = null)
{
    if (!$post_id) {
        $post_id = get_the_ID();
    }

    if (!$post_id) {
        return 0;
    }

    $views = get_post_meta($post_id, '_spvc_views', true);

    if (empty($views)) {
        return 0;
    }


    return (int) $views;
}

/**
 * Increase view count when viewing a single post.
 */
function spvc_increment_post_views()
{
    // Don't count views in admin or for non-single posts.
    if (is_admin() || !is_singular('post')) {
        return;
    }

    global $post;

    if (!$post || empty($post->ID)) {
        return;
    }

    $post_id = $post->ID;

    // Get current views
    $views = spvc_get_post_views($post_id);

    // Increase by 1
    $views++;

    // Save it back
    update_post_meta($post_id, '_spvc_views', $views);
}
add_action('wp', 'spvc_increment_post_views');


/**
 * Append view count to the end of post content.
 *
 * @param string $content
 * @return string
 */
function spvc_append_views_to_content($content)
{

    // Check if user disabled front-end output
    if (!get_option('spvc_show_on_front')) {
        return $content;
    }

    if (is_singular('post') && in_the_loop() && is_main_query()) {

        $views = spvc_get_post_views();

        $icon = get_option('spvc_icon', '👁️');
        $label = get_option('spvc_label_text', 'views');
        $color = get_option('spvc_text_color', '#000000');
        $font_size = get_option('spvc_font_size', 14);

        $html = "<p class='spvc-views' style='margin-top:20px; font-size:{$font_size}px; color:{$color}; opacity:0.9;'>";
        $html .= "{$icon} ";
        $html .= esc_html($views) . " " . esc_html($label);
        $html .= "</p>";

        $content .= $html;
    }

    return $content;
}
add_filter('the_content', 'spvc_append_views_to_content');



/**
 * Add "Views" column in admin posts list.
 */
function spvc_add_views_column($columns)
{
    if (get_option('spvc_show_admin_column')) {

        $columns['spvc_views'] = __('Views', 'simple-post-views-counter');
    }

    return $columns;
}
add_filter('manage_posts_columns', 'spvc_add_views_column');

/**
 * Render "Views" column content.
 */
function spvc_render_views_column($column, $post_id)
{
    if ('spvc_views' === $column) {
        echo esc_html(spvc_get_post_views($post_id));
    }
}
add_action('manage_posts_custom_column', 'spvc_render_views_column', 10, 2);

