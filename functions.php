<?php
// 基本設定
function my_setup()
{
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action("after_setup_theme", "my_setup");

// スクリプトとスタイルの統合読み込み
function my_theme_scripts_all()
{

    // --- 1. CSSの読み込み ---
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/public/assets/css/style.css',
        array(),
        filemtime(get_theme_file_path('/public/assets/css/style.css'))
    );

    // --- 2. 共通JSの読み込み ---
    // script.js
    wp_enqueue_script(
        'main-js',
        get_template_directory_uri() . '/src/js/script.js',
        array('jquery'),
        filemtime(get_theme_file_path('/src/js/script.js')),
        true
    );

    // cart.js
    wp_enqueue_script(
        'cart-js',
        get_template_directory_uri() . '/src/js/cart.js',
        array(),
        filemtime(get_theme_file_path('/src/js/cart.js')),
        true
    );

    // --- 3. ページ限定のJS/CSS読み込み ---

    // MadeToOrder
    if (is_page('made-to-order')) {
        wp_enqueue_script(
            'MadeToOrder-js',
            get_template_directory_uri() . '/src/js/MadeToOrder.js',
            array(),
            filemtime(get_theme_file_path('/src/js/MadeToOrder.js')),
            true
        );
        // Model Viewer (3D) もここで読み込む
        wp_enqueue_script('model-viewer', 'https://ajax.googleapis.com/ajax/libs/model-viewer/2.1.1/model-viewer.min.js', array(), null, true);
    }

    // 店舗アクセス (Flatpickr / FullCalendar)
    if (is_page('store-access')) {
        // Flatpickr
        wp_enqueue_style('flatpickr-css', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css');
        wp_enqueue_script('flatpickr-js', 'https://cdn.jsdelivr.net/npm/flatpickr', array(), null, true);
        wp_enqueue_script('flatpickr-ja', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ja.js', array('flatpickr-js'), null, true);

        // FullCalendar
        wp_enqueue_script('fullcalendar', 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js', array(), null, true);
    }
}
add_action('wp_enqueue_scripts', 'my_theme_scripts_all');

// --- 4. デフェル（defer）とtype="module"の付与設定 ---
function add_defer_and_module_attributes($tag, $handle)
{
    // 1. defer (遅延読み込み) を付与するスクリプト
    $defer_scripts = array('main-js', 'cart-js', 'MadeToOrder-js', 'flatpickr-js', 'flatpickr-ja', 'fullcalendar');

    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }

    // 2. model-viewer は type="module" が必要
    if ($handle === 'model-viewer') {
        return str_replace(' src', ' type="module" src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'add_defer_and_module_attributes', 10, 2);

// --- 5. Google Fonts の Preconnect (header.phpに直接書かなくて済む) ---
function add_google_fonts_preconnect_head()
{
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action('wp_head', 'add_google_fonts_preconnect_head', 0);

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


/**
 * カスタム投稿タイプ「銅材の特徴」を追加
 */
function create_Copper_post_type()
{
    register_post_type(
        'copper',
        array(
            'labels' => array(
                'name'          => '銅材',
                'singular_name' => '銅材',
                'add_new'       => '新規追加',
                'add_new_item'  => '新しい銅材の特徴を追加',
                'edit_item'     => '銅材の特徴を編集',
                'all_items'     => '銅材の特徴一覧',
                'search_items'  => '銅材を検索',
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

    // 銅材の特徴専用のカテゴリー（タクソノミー)
    register_taxonomy('copper_category', 'copper', array(
        'labels' => array(
            'name' => '銅材カテゴリー',
        ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'create_Copper_post_type');

// 商品一覧 銅材（タクソノミー）
function register_custom_taxonomy_material()
{
    $args = array(
        'label'        => '鋼材',
        'public'       => true,
        'hierarchical' => true, // 階層あり（カテゴリー形式）
        'show_in_rest' => true, // GutenbergやAPIで利用可能にする
    );
    register_taxonomy('material', 'post', $args);
}
add_action('init', 'register_custom_taxonomy_material');
