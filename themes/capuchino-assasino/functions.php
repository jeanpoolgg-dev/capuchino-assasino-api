<?php

// Enable featured images support
add_theme_support( 'post-thumbnails' );


// Change ACF REST API format to 'standard'
add_filter('acf/settings/rest_api_format', function(){
    return 'standard';
});