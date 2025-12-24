=== WordPress Book Plugin - Learning Project ===
Contributors: Shahadat Mia

A learning project to understand WordPress plugin development with Custom Post Types, REST API, and AJAX search functionality.

== Description ==

**Note: This is a learning/educational project, not intended for production use.**

This plugin was created as a hands-on learning project to understand and practice modern WordPress development concepts including:

* Custom Post Type (CPT) registration
* REST API endpoint creation
* AJAX implementation with jQuery
* Object-Oriented Programming (OOP) in WordPress
* Debouncing technique for performance optimization
* WordPress security best practices
* Plugin file structure and organization

= What I Built =

**1. Custom Post Type**
Created a "Book" custom post type to learn CPT registration, labels configuration, and admin UI setup.

**2. REST API Endpoint**
Built `/wp-json/mybook/v1/books` endpoint to understand API development, query parameters, and data formatting.

**3. AJAX Live Search**
Implemented real-time search functionality using jQuery AJAX with async/await pattern.

**4. Debouncing**
Added 400ms debounce delay to optimize API calls and improve performance.

**5. OOP Architecture**
Organized code using classes with Singleton pattern for better structure and maintainability.

= Technologies & Concepts =

* PHP 7.4+ (Object-Oriented)
* WordPress REST API
* jQuery AJAX
* JavaScript async/await
* Singleton Design Pattern
* Debouncing technique
* WordPress hooks and filters
* Data sanitization and escaping

== Learning Goals ==

Through this project, I practiced:

✓ WordPress Custom Post Type registration
✓ Creating custom REST API endpoints
✓ AJAX implementation with jQuery
✓ Object-Oriented Programming principles
✓ Modern JavaScript (async/await)
✓ Performance optimization (debouncing)
✓ WordPress security (sanitization/escaping)
✓ Plugin file structure best practices
✓ Git version control
✓ Technical documentation

== Installation ==

This is a learning project. To test it:

1. Download or clone the plugin
2. Upload to `/wp-content/plugins/` directory
3. Activate through WordPress admin
4. Go to Settings > Permalinks and click "Save Changes"
5. Create some books from "Books" menu
6. Add `[book_search]` shortcode to any page

== Usage ==

= Creating Books =
1. Go to "Books" in admin menu
2. Click "Add New"
3. Enter title and content
4. Publish

= Adding Search Interface =
Use shortcode in any page:
```
[book_search]
```

Custom placeholder:
```
[book_search placeholder="Search for books..."]
```

= Testing REST API =
Access the endpoint directly:
```
GET /wp-json/mybook/v1/books
GET /wp-json/mybook/v1/books?search=query
```

== File Structure ==

```
my-quote-plugin/
├── my-quote-plugin.php          # Main plugin file (entry point)
├── includes/
│   ├── class-book-rest-api.php  # REST API handler class
│   └── class-book-shortcode.php # Shortcode handler class
└── assets/
    ├── book-search.js           # Frontend JavaScript
    └── book-search.css          # Styles
```

== Code Examples ==

= Main Plugin Class (Singleton Pattern) =
```php
class MyBookPlugin {
    private static $instance = null;
    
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
}
```

= REST API Registration =
```php
class BookRestAPI {
    public function register_routes() {
        register_rest_route( 'mybook/v1', '/books', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_books' ),
            'permission_callback' => '__return_true',
        ));
    }
}
```

= AJAX Search with Debouncing =
```javascript
let debounceTimer;

$('#book-search-input').on('keyup', function() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        fetchBooks(query);
    }, 400); // Wait 400ms after typing stops
});

async function fetchBooks(query) {
    const data = await $.ajax({
        url: bookSearchVars.rest_url,
        data: { search: query }
    });
    // Display results
}
```

== Key Concepts Learned ==

= 1. WordPress Hooks =
```php
add_action('init', array($this, 'register_post_type'));
add_action('rest_api_init', array($this, 'register_routes'));
add_shortcode('book_search', array($this, 'render_shortcode'));
```

= 2. Data Security =
```php
// Sanitization
$search = sanitize_text_field($request->get_param('search'));

// Escaping
echo esc_attr($value);
echo esc_url($url);
```

= 3. WordPress Query =
```php
$books = get_posts(array(
    'post_type' => 'book',
    's'         => $search_query,
    'numberposts' => -1
));
```

= 4. Localize Script =
```php
wp_localize_script('book-search-js', 'bookSearchVars', array(
    'rest_url' => rest_url('mybook/v1/books')
));
```

== Challenges Solved ==

= Challenge 1: jQuery $ not working =
Problem: `Uncaught TypeError: $ is not a function`

Solution: WordPress uses noConflict mode, wrap code:
```javascript
(function($) {
    // $ works here
})(jQuery);
```

= Challenge 2: Search not filtering =
Problem: API returned all books regardless of search query

Solution: Added search parameter handling:
```php
if (!empty($search_query)) {
    $args['s'] = sanitize_text_field($search_query);
}
```

= Challenge 3: Too many API requests =
Problem: Every keystroke triggered API call

Solution: Implemented 400ms debouncing to wait for user to finish typing

== REST API Response Format ==

```json
[
  {
    "id": 123,
    "title": "Book Title",
    "content": "Trimmed content (30 words)...",
    "excerpt": "Book excerpt",
    "f_image": "https://example.com/image.jpg",
    "link": "https://example.com/book/book-title"
  }
]
```

== Frequently Asked Questions ==

= Is this ready for production? =
No, this is a learning project created to practice WordPress development concepts.

= Can I use this code in my project? =
Yes! The code is open source (GPL v2). Feel free to learn from it or adapt it.

= What was the hardest part? =
Understanding WordPress hooks system and implementing proper OOP structure were the most challenging.

= Why OOP instead of procedural? =
OOP provides better code organization, reusability, and follows WordPress modern development standards.


== Changelog ==

= 1.0 - Initial Learning =
* Basic custom post type registration
* Simple REST API endpoint
* Basic shortcode implementation
* Procedural code structure

== Learning Resources Used ==

* WordPress Plugin Handbook - https://developer.wordpress.org/plugins/
* REST API Handbook - https://developer.wordpress.org/rest-api/
* jQuery Documentation - https://api.jquery.com/
* JavaScript MDN Docs - https://developer.mozilla.org/
* Stack Overflow for debugging
* WordPress Codex

== What I Learned ==

**WordPress Concepts:**
* How CPT registration works internally
* REST API architecture and routing
* WordPress hook system (actions/filters)
* wp_enqueue_script and wp_localize_script
* WordPress query system

**JavaScript Concepts:**
* Async/await with Promises
* jQuery AJAX methods
* Event handling and debouncing
* DOM manipulation

**Security:**
* Input sanitization techniques
* Output escaping methods
* Why nonces are important
* ABSPATH security check

== Project Stats ==

* Total Files: 6
* PHP Classes: 3
* Lines of Code: ~500+
* Functions/Methods: 15+
* Concepts Practiced: 10+
* Hours Spent: [Your time]
* Coffee Consumed: ☕☕☕

== Acknowledgments ==

This learning project was made possible by:

* WordPress documentation and community
* Stack Overflow community
* Various WordPress tutorial blogs
* GitHub for version control learning
* And lots of trial and error! 😅

== Author ==
* Shahadat Mia
* Email: shahadatmia.dev@gmail.com

== License ==

GPL v2 or later

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation.

---

**Built with 💡 as a learning project**

Questions, suggestions, or found a bug? Open an issue on GitHub!