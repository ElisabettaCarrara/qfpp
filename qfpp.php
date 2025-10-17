<?php
/*
 * Plugin Name: Quill Frontend Post Publisher
 * Description: Experimental ClassicPress plugin to publish default posts from front-end using Quill editor.
 * Version: 0.1
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Enqueue Quill CSS/JS and our custom JS
function qfpp_enqueue_scripts() {
    if ( ! is_admin() ) {
        wp_enqueue_style( 'quill-css', 'https://cdn.quilljs.com/1.3.7/quill.snow.css' );
        wp_enqueue_script( 'quill-js', 'https://cdn.quilljs.com/1.3.7/quill.min.js', [], '1.3.7', true );

        wp_enqueue_script( 'qfpp-js', plugin_dir_url( __FILE__ ) . 'js/qfpp.js', ['quill-js'], '0.1', true );

        wp_localize_script( 'qfpp-js', 'qfpp_ajax', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'qfpp_nonce' ),
        ] );
    }
}
add_action( 'wp_enqueue_scripts', 'qfpp_enqueue_scripts' );

// AJAX image upload handler
add_action( 'wp_ajax_qfpp_upload_image', 'qfpp_ajax_image_upload' );
add_action( 'wp_ajax_nopriv_qfpp_upload_image', 'qfpp_ajax_image_upload' );
function qfpp_ajax_image_upload() {
    check_ajax_referer( 'qfpp_nonce', '_wpnonce' );

    if ( empty( $_FILES['upload_image'] ) || ! function_exists( 'media_handle_upload' ) ) {
        wp_send_json_error( [ 'message' => 'Image upload not available.' ] );
    }

    $attachment_id = media_handle_upload( 'upload_image', 0 );

    if ( is_wp_error( $attachment_id ) ) {
        wp_send_json_error( [ 'message' => $attachment_id->get_error_message() ] );
    }

    $image_url = wp_get_attachment_url( $attachment_id );
    wp_send_json_success( [ 'url' => $image_url ] );
}

// Shortcode outputs front-end form container for Quill editor
function qfpp_frontend_post_form_shortcode() {
    if ( ! is_user_logged_in() ) {
        return '<p>You must be logged in to submit a post.</p>';
    }

    ob_start(); ?>
    <form id="qfpp-post-form" method="post">
        <p>
            <label for="qfpp-post-title">Post Title</label><br />
            <input type="text" id="qfpp-post-title" name="qfpp_post_title" required style="width:100%;max-width:400px;">
        </p>

        <p>
            <label>Post Content</label>
            <div id="quill-editor" style="height: 300px; background: #fff;"></div>
            <input type="hidden" name="qfpp_post_content" id="qfpp-post-content">
        </p>

        <?php wp_nonce_field( 'qfpp_submit_post', 'qfpp_nonce_field' ); ?>

        <p><input type="submit" value="Submit Post"></p>
        <div id="qfpp-message"></div>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode( 'qfpp_post_form', 'qfpp_frontend_post_form_shortcode' );

// AJAX post submission handler
add_action( 'wp_ajax_qfpp_submit_post', 'qfpp_submit_post_callback' );
function qfpp_submit_post_callback() {
    check_ajax_referer( 'qfpp_submit_post', 'qfpp_nonce_field' );

    if ( ! is_user_logged_in() ) {
        wp_send_json_error( [ 'message' => 'You must be logged in to submit a post.' ] );
    }

    $title   = isset( $_POST['qfpp_post_title'] ) ? sanitize_text_field( $_POST['qfpp_post_title'] ) : '';
    $content = isset( $_POST['qfpp_post_content'] ) ? wp_kses_post( $_POST['qfpp_post_content'] ) : '';

    if ( empty( $title ) || empty( $content ) ) {
        wp_send_json_error( [ 'message' => 'Title and content are required.' ] );
    }

    $new_post = [
        'post_title'   => $title,
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_author'  => get_current_user_id(),
        'post_type'    => 'post',
    ];

    $post_id = wp_insert_post( $new_post );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( [ 'message' => $post_id->get_error_message() ] );
    }

    wp_send_json_success( [ 'post_id' => $post_id ] );
}
