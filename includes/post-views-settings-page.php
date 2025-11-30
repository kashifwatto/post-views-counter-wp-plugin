<?php 
/**
 * Add settings menu under Posts
 */
function spvc_add_settings_page() {
    add_submenu_page(
        'edit.php',                               // Parent menu: Posts
        'Post Views Settings',                     // Page title
        'Post Views Settings',                     // Menu title
        'manage_options',                          // Capability
        'spvc-settings',                           // Slug
        'spvc_render_settings_page'                // Callback
    );
}
add_action( 'admin_menu', 'spvc_add_settings_page' );

/**
 * Register plugin settings
 */
function spvc_register_settings() {

    // Enable/Disable showing on front
    register_setting( 'spvc_settings_group', 'spvc_show_on_front' );

    // Enable/Disable admin column
    register_setting( 'spvc_settings_group', 'spvc_show_admin_column' );

    // Text color
    register_setting( 'spvc_settings_group', 'spvc_text_color' );

    // Font size
    register_setting( 'spvc_settings_group', 'spvc_font_size' );

    // Custom label text
    register_setting( 'spvc_settings_group', 'spvc_label_text' );

    // Icon
    register_setting( 'spvc_settings_group', 'spvc_icon' );
}
add_action( 'admin_init', 'spvc_register_settings' );
/**
 * Render plugin settings page
 */
function spvc_render_settings_page() {
    ?>
    <div class="wrap">
        <h1>Post Views Settings</h1>

        <form method="post" action="options.php">
            <?php settings_fields( 'spvc_settings_group' ); ?>
            <?php do_settings_sections( 'spvc_settings_group' ); ?>

            <table class="form-table">

                <tr>
                    <th scope="row">Show on Front-End</th>
                    <td>
                        <input type="checkbox" name="spvc_show_on_front" value="1" 
                        <?php checked( get_option('spvc_show_on_front'), 1 ); ?> />
                        Enable view counts on single post pages
                    </td>
                </tr>

                <tr>
                    <th scope="row">Show Admin Column</th>
                    <td>
                        <input type="checkbox" name="spvc_show_admin_column" value="1"
                        <?php checked( get_option('spvc_show_admin_column'), 1 ); ?> />
                        Show views column in post list
                    </td>
                </tr>

                <tr>
                    <th scope="row">Text Label</th>
                    <td>
                        <input type="text" name="spvc_label_text" 
                        value="<?php echo esc_attr( get_option('spvc_label_text', 'views') ); ?>" />
                    </td>
                </tr>

                <tr>
                    <th scope="row">Icon</th>
                    <td>
                        <input type="text" name="spvc_icon"
                        value="<?php echo esc_attr( get_option('spvc_icon', '👁️') ); ?>" />
                        <p class="description">Example: 👁️ 🔥 ⭐ 👀</p>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Font Size (px)</th>
                    <td>
                        <input type="number" name="spvc_font_size" 
                        value="<?php echo esc_attr( get_option('spvc_font_size', 14) ); ?>" />
                    </td>
                </tr>

                <tr>
                    <th scope="row">Text Color</th>
                    <td>
                        <input type="color" name="spvc_text_color" 
                        value="<?php echo esc_attr( get_option('spvc_text_color', '#000000') ); ?>" />
                    </td>
                </tr>

            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
