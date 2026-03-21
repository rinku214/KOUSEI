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
    // Google Fonts の読み込み
    wp_enqueue_style('google-fonts-tinos', 'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&family=Shippori+Mincho&display=swap, https://fonts.gstatic.com, https://fonts.googleapis.com', array(), null);

    // style.css の読み込み
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/public/assets/css/style.css',
        array(),
        filemtime(get_theme_file_path('/public/assets/css/style.css'))
    );

    // script.js の読み込み
    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/src/js/script.js',
        array('jquery'),
        filemtime(get_theme_file_path('/src/js/script.js')),
        true
    );
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');

/**
 * カスタム投稿タイプ「お知らせ」を追加
 */
function create_News_post_type()
{
    register_post_type(
        'news',
        array(
            'labels' => array(
                'name'          => 'お知らせ',
                'singular_name' => 'お知らせ',
                'add_new'       => '新規追加',
                'add_new_item'  => '新しいお知らせを追加',
                'edit_item'     => 'お知らせを編集',
                'all_items'     => 'お知らせ一覧',
                'search_items'  => 'お知らせを検索',
            ),
            'public'        => true,
            'has_archive'   => true,
            'menu_position' => 5,
            'hierarchical'  => false,
            'supports'      => array(
                'title',
                'editor',
                'thumbnail',
                'excerpt',
                'custom-fields'
            ),
            'show_in_rest'  => true,
        )
    );

    // お知らせ専用のカテゴリー（タクソノミー)
    register_taxonomy('News_category', 'news', array(
        'labels' => array(
            'name' => 'お知らせカテゴリー',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'create_News_post_type');
