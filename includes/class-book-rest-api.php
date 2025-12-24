<?php
/**
 * REST API Handler Class
 */

if ( !defined( 'ABSPATH' ) ) {
    exit;
}

class BookRestAPI {
    
    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }
    
    public function register_routes() {
        register_rest_route( 'mybook/v1', '/books', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_books' ),
            'permission_callback' => '__return_true',
        ) );
    }
    
    public function get_books( $request ) {
        $search_query = $request->get_param('search');
        
        $args = array(
            'post_type'   => 'book',
            'numberposts' => -1,
            'post_status' => 'publish',
        );
        
        if ( !empty($search_query) ) {
            $args['s'] = sanitize_text_field($search_query);
        }
        
        $books = get_posts( $args );
        
        return $this->format_books_data( $books );
    }
    
    private function format_books_data( $books ) {
        $data = array();
        
        foreach ( $books as $book ) {
            $data[] = array(
                'id'      => $book->ID,
                'title'   => $book->post_title,
                'content' => wp_trim_words( $book->post_content, 30 ),
                'excerpt' => $book->post_excerpt,
                'f_image' => get_the_post_thumbnail_url( $book->ID, 'full' ),
                'link'    => get_permalink( $book->ID ),
            );
        }
        
        return $data;
    }
}