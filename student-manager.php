<?php
/*
Plugin Name: Student Manager
Description: Plugin quản lý Sinh viên với Custom Post Type, Custom Meta Boxes và Shortcode hiển thị danh sách.
Version: 1.0
Author: Kien
*/

// Ngăn chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

// Định nghĩa đường dẫn
define( 'SM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Nhúng các file xử lý logic
require_once SM_PLUGIN_DIR . 'includes/cpt-student.php';
require_once SM_PLUGIN_DIR . 'includes/meta-boxes.php';
require_once SM_PLUGIN_DIR . 'includes/shortcode.php';

// Tải file CSS cho giao diện Frontend
function sm_enqueue_assets() {
    wp_enqueue_style( 'sm-style', SM_PLUGIN_URL . 'assets/style.css' );
}
add_action( 'wp_enqueue_scripts', 'sm_enqueue_assets' );