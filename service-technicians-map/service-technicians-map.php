<?php
/**
 * Plugin Name: Service Technicians Map
 * Description: A plugin to display service technicians on an interactive map of Iran.
 * Version: 1.0
 * Author: Jules
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

function stm_register_technician_cpt() {
    $labels = array(
        'name'                  => _x( 'Service Technicians', 'Post type general name', 'service-technicians-map' ),
        'singular_name'         => _x( 'Service Technician', 'Post type singular name', 'service-technicians-map' ),
        'menu_name'             => _x( 'Service Technicians', 'Admin Menu text', 'service-technicians-map' ),
        'name_admin_bar'        => _x( 'Service Technician', 'Add New on Toolbar', 'service-technicians-map' ),
        'add_new'               => __( 'Add New', 'service-technicians-map' ),
        'add_new_item'          => __( 'Add New Service Technician', 'service-technicians-map' ),
        'new_item'              => __( 'New Service Technician', 'service-technicians-map' ),
        'edit_item'             => __( 'Edit Service Technician', 'service-technicians-map' ),
        'view_item'             => __( 'View Service Technician', 'service-technicians-map' ),
        'all_items'             => __( 'All Service Technicians', 'service-technicians-map' ),
        'search_items'          => __( 'Search Service Technicians', 'service-technicians-map' ),
        'parent_item_colon'     => __( 'Parent Service Technicians:', 'service-technicians-map' ),
        'not_found'             => __( 'No service technicians found.', 'service-technicians-map' ),
        'not_found_in_trash'    => __( 'No service technicians found in Trash.', 'service-technicians-map' ),
        'featured_image'        => _x( 'Service Technician Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'service-technicians-map' ),
        'set_featured_image'    => _x( 'Set technician image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'service-technicians-map' ),
        'remove_featured_image' => _x( 'Remove technician image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'service-technicians-map' ),
        'use_featured_image'    => _x( 'Use as technician image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'service-technicians-map' ),
        'archives'              => _x( 'Service Technician archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'service-technicians-map' ),
        'insert_into_item'      => _x( 'Insert into service technician', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'service-technicians-map' ),
        'uploaded_to_this_item' => _x( 'Uploaded to this service technician', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'service-technicians-map' ),
        'filter_items_list'     => _x( 'Filter service technicians list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'service-technicians-map' ),
        'items_list_navigation' => _x( 'Service Technicians list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'service-technicians-map' ),
        'items_list'            => _x( 'Service Technicians list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'service-technicians-map' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'service-technician' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'menu_icon'          => 'dashicons-admin-users',
    );

    register_post_type( 'service_technician', $args );
}
add_action( 'init', 'stm_register_technician_cpt' );

function stm_add_custom_meta_boxes() {
    add_meta_box(
        'stm_technician_details',
        'Technician Details',
        'stm_technician_details_meta_box_html',
        'service_technician',
        'normal',
        'default'
    );
}
add_action( 'add_meta_boxes', 'stm_add_custom_meta_boxes' );

function stm_technician_details_meta_box_html( $post ) {
    $phone = get_post_meta( $post->ID, '_technician_phone', true );
    $province = get_post_meta( $post->ID, '_technician_province', true );
    $city = get_post_meta( $post->ID, '_technician_city', true );
    ?>
    <p>
        <label for="stm_technician_phone">Phone Number</label>
        <input type="text" id="stm_technician_phone" name="stm_technician_phone" value="<?php echo esc_attr( $phone ); ?>" class="widefat">
    </p>
    <p>
        <label for="stm_technician_province">Province</label>
        <input type="text" id="stm_technician_province" name="stm_technician_province" value="<?php echo esc_attr( $province ); ?>" class="widefat">
    </p>
    <p>
        <label for="stm_technician_city">City</label>
        <input type="text" id="stm_technician_city" name="stm_technician_city" value="<?php echo esc_attr( $city ); ?>" class="widefat">
    </p>
    <?php
}

function stm_save_technician_meta( $post_id ) {
    if ( array_key_exists( 'stm_technician_phone', $_POST ) ) {
        update_post_meta(
            $post_id,
            '_technician_phone',
            sanitize_text_field( $_POST['stm_technician_phone'] )
        );
    }
    if ( array_key_exists( 'stm_technician_province', $_POST ) ) {
        update_post_meta(
            $post_id,
            '_technician_province',
            sanitize_text_field( $_POST['stm_technician_province'] )
        );
    }
    if ( array_key_exists( 'stm_technician_city', $_POST ) ) {
        update_post_meta(
            $post_id,
            '_technician_city',
            sanitize_text_field( $_POST['stm_technician_city'] )
        );
    }
}
add_action( 'save_post', 'stm_save_technician_meta' );

function stm_add_import_submenu_page() {
    add_submenu_page(
        'edit.php?post_type=service_technician',
        'Import Technicians',
        'Import',
        'manage_options',
        'stm-import',
        'stm_import_page_html'
    );
}
add_action( 'admin_menu', 'stm_add_import_submenu_page' );

function stm_register_shortcode() {
    add_shortcode( 'stm_map', 'stm_map_shortcode_html' );
}
add_action( 'init', 'stm_register_shortcode' );

function stm_map_shortcode_html() {
    ob_start();
    ?>
    <div id="stm-map-container">
        <?php echo file_get_contents( plugin_dir_path( __FILE__ ) . 'assets/iranLow.svg' ); ?>
    </div>
    <div id="stm-results-container"></div>
    <?php
    return ob_get_clean();
}

function stm_enqueue_scripts() {
    wp_enqueue_style( 'stm-style', plugin_dir_url( __FILE__ ) . 'assets/css/style.css' );
    wp_enqueue_script( 'stm-map-js', plugin_dir_url( __FILE__ ) . 'assets/js/map.js', array( 'jquery' ), '1.0', true );
    wp_localize_script( 'stm-map-js', 'stm_ajax', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
}
add_action( 'wp_enqueue_scripts', 'stm_enqueue_scripts' );

function stm_get_technicians_ajax_handler() {
    $province = sanitize_text_field( $_POST['province'] );

    $args = array(
        'post_type'      => 'service_technician',
        'posts_per_page' => -1,
        'meta_query'     => array(
            array(
                'key'     => '_technician_province',
                'value'   => $province,
                'compare' => '=',
            ),
        ),
    );

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $phone = get_post_meta( get_the_ID(), '_technician_phone', true );
            $city = get_post_meta( get_the_ID(), '_technician_city', true );
            ?>
            <div class="technician-card">
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="technician-image">
                        <?php the_post_thumbnail( 'thumbnail' ); ?>
                    </div>
                <?php endif; ?>
                <div class="technician-details">
                    <h3><?php the_title(); ?></h3>
                    <p><strong>Province:</strong> <?php echo esc_html( $province ); ?></p>
                    <p><strong>City:</strong> <?php echo esc_html( $city ); ?></p>
                    <p><strong>Phone:</strong> <?php echo esc_html( $phone ); ?></p>
                    <div class="technician-description">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<p>No service technicians found for this province.</p>';
    }

    wp_die();
}
add_action( 'wp_ajax_stm_get_technicians', 'stm_get_technicians_ajax_handler' );
add_action( 'wp_ajax_nopriv_stm_get_technicians', 'stm_get_technicians_ajax_handler' );

function stm_import_page_html() {
    if ( isset( $_POST['stm_import_submit'] ) && isset( $_FILES['stm_import_file'] ) ) {
        stm_handle_import();
    }
    ?>
    <div class="wrap">
        <h1>Import Service Technicians</h1>
        <form method="post" enctype="multipart/form-data">
            <p>
                <label for="stm_import_file">Select Excel File (.xlsx)</label>
                <input type="file" id="stm_import_file" name="stm_import_file" accept=".xlsx">
            </p>
            <p>
                <?php submit_button( 'Import', 'primary', 'stm_import_submit', false ); ?>
            </p>
        </form>
    </div>
    <?php
}

function stm_handle_import() {
    require_once 'vendor/autoload.php';

    $file = $_FILES['stm_import_file']['tmp_name'];

    $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();

    // Remove header row
    array_shift( $rows );

    foreach ( $rows as $row ) {
        $name = $row[0];
        $phone = $row[1];
        $province = $row[2];
        $city = $row[3];
        $image_url = $row[4];
        $description = $row[5];

        $post_data = array(
            'post_title'   => $name,
            'post_content' => $description,
            'post_status'  => 'publish',
            'post_type'    => 'service_technician',
        );

        $post_id = wp_insert_post( $post_data );

        if ( $post_id ) {
            update_post_meta( $post_id, '_technician_phone', $phone );
            update_post_meta( $post_id, '_technician_province', $province );
            update_post_meta( $post_id, '_technician_city', $city );

            if ( ! empty( $image_url ) ) {
                // Sideload image
                require_once( ABSPATH . 'wp-admin/includes/media.php' );
                require_once( ABSPATH . 'wp-admin/includes/file.php' );
                require_once( ABSPATH . 'wp-admin/includes/image.php' );
                $image_id = media_sideload_image( $image_url, $post_id, $name, 'id' );
                if ( ! is_wp_error( $image_id ) ) {
                    set_post_thumbnail( $post_id, $image_id );
                }
            }
        }
    }

    echo '<div class="updated"><p>Import complete!</p></div>';
}
