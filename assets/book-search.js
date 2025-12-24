(function($) {
    'use strict';
    
    let debounceTimer;

    async function fetchBooks(query = '') {
        try {
            if(query.trim() === '') {
                $('#book-search-results').empty();
                return;
            }
            
            $('#book-search-results').html('<li>Loading...</li>');
            
            const data = await $.ajax({
                url: bookSearchVars.rest_url,
                type: 'GET',
                data: { search: query },
                dataType: 'json'
            });
            
            const $list = $('#book-search-results');
            $list.empty();
            
            if(data.length === 0) {
                $list.html('<li>No books found.</li>');
                return;
            }
            
            $.each(data, function(index, book) {
                const $li = $('<li></li>');
                $li.html(`<strong>${book.title}</strong><br>${book.content}`);
                $list.append($li);
            });
            
        } catch(error) {
            console.error('Error:', error);
            $('#book-search-results').html('<li>Error loading books. Please try again.</li>');
        }
    }

    $(document).ready(function() {
        
        $('#book-search-input').on('keyup', function() {
            clearTimeout(debounceTimer);
            const query = $(this).val();
            debounceTimer = setTimeout(() => {
                fetchBooks(query);
            }, 400);
        });
        
        $('#book-search-btn').on('click', function() {
            const query = $('#book-search-input').val();
            fetchBooks(query);
        });
        
    });

})(jQuery);