<?php

function my_setup()
{
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action("after_setup_theme", "my_setup");

function my_theme_scripts()
{
    // Google Fonts
    wp_enqueue_style('google-fonts-tinos', 'https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap', array(), null);

    // reset.css
    wp_enqueue_style(
        'reset',
        get_template_directory_uri() . '/css/reset.css',
        array(),
        filemtime(get_theme_file_path('/css/reset.css')),
        'all'
    );

    // CSS
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/css/style.css',
        array('reset'),
        filemtime(get_theme_file_path('/css/style.css'))
    );

    // 共通 JS
    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/js/script.js',
        array('jquery'),
        filemtime(get_theme_file_path('/js/script.js')),
        true
    );
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');

// preconnect を追加してフォント読み込みを最適化
add_action('wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 5);
