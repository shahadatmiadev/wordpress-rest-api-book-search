<?php
/**
 * Plugin Name: My Quote Plugin
 * Description: Short demo plugin for REST API - OOP Style
 * Version: 2.0
 * Author: Your Name
 */

if ( !defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'MQP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MQP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Main Plugin Class
class MyBookPlugin {
    
    private static $instance = null;
    
    // Singleton Pattern
    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }
    
    private function load_dependencies() {
        // Load class files
        require_once MQP_PLUGIN_DIR . 'includes/class-book-rest-api.php';
        require_once MQP_PLUGIN_DIR . 'includes/class-book-shortcode.php';
        
        // Initialize classes
        new BookRestAPI();
        new BookShortcode();
    }
    
    private function init_hooks() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }
    
    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Books', 'Post type general name', 'textdomain' ),
            'singular_name'         => _x( 'Book', 'Post type singular name', 'textdomain' ),
            'menu_name'             => _x( 'Books', 'Admin Menu text', 'textdomain' ),
            'name_admin_bar'        => _x( 'Book', 'Add New on Toolbar', 'textdomain' ),
            'add_new'               => __( 'Add New', 'textdomain' ),
            'add_new_item'          => __( 'Add New Book', 'textdomain' ),
            'new_item'              => __( 'New Book', 'textdomain' ),
            'edit_item'             => __( 'Edit Book', 'textdomain' ),
            'view_item'             => __( 'View Book', 'textdomain' ),
            'all_items'             => __( 'All Books', 'textdomain' ),
            'search_items'          => __( 'Search Books', 'textdomain' ),
            'not_found'             => __( 'No books found.', 'textdomain' ),
            'not_found_in_trash'    => __( 'No books found in Trash.', 'textdomain' ),
        );
        
        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'book' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
        );
        
        register_post_type( 'book', $args );
    }
}

// Initialize Plugin
function run_my_book_plugin() {
    return MyBookPlugin::get_instance();
}

run_my_book_plugin();