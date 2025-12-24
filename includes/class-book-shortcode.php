<?php
/**
 * Shortcode Handler Class
 */

if ( !defined( 'ABSPATH' ) ) {
    exit;
}

class BookShortcode {
    
    public function __construct() {
        add_shortcode( 'book_search', array( $this, 'render_shortcode' ) );
    }
    
    public function render_shortcode( $atts ) {
        // Shortcode attributes
        $atts = shortcode_atts( array(
            'placeholder' => 'Search books...',
        ), $atts );
        
        $this->enqueue_assets();
        
        ob_start();
        ?>
        <div id="book-search-app">
            <h2>Book Search</h2>
            <input type="text" id="book-search-input" placeholder="<?php echo esc_attr( $atts['placeholder'] ); ?>">
            <button id="book-search-btn">Search</button>
            <ul id="book-search-results"></ul>
        </div>
        <?php
        return ob_get_clean();
    }
    
    private function enqueue_assets() {
        wp_enqueue_script(
            'book-search-js',
            MQP_PLUGIN_URL . 'assets/book-search.js',
            array('jquery'),
            '2.0',
            true
        );
        
        wp_localize_script( 'book-search-js', 'bookSearchVars', array(
            'rest_url' => esc_url( rest_url( 'mybook/v1/books' ) ),
            'nonce'    => wp_create_nonce( 'wp_rest' ),
        ) );
        
        wp_enqueue_style(
            'book-search-css',
            MQP_PLUGIN_URL . 'assets/book-search.css',
            array(),
            '2.0'
        );
    }
}