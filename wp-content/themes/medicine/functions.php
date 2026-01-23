<?php
/**
 * medicine-theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package medicine-theme
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function medicine_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on medicine-theme, use a find and replace
		* to change 'medicine' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'medicine', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'medicine' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'medicine_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'medicine_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function medicine_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'medicine_content_width', 640 );
}
add_action( 'after_setup_theme', 'medicine_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function medicine_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'medicine' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'medicine' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'medicine_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function medicine_scripts() {
	wp_enqueue_style( 'medicine-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_enqueue_style( 'medicine-style-custom',  get_template_directory_uri() . '/css/custom-style.css', array(), _S_VERSION );
	wp_style_add_data( 'medicine-style', 'rtl', 'replace' );

	wp_enqueue_script( 'medicine-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'medicine_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/*------------------------------------------------------------------------*/

function my_register_cpt() {
    $labels = array(
        'name'               => _x('Доктора', 'Post Type General Name', 'your-text-domain'),
        'singular_name'      => _x('Доктор', 'Post Type Singular Name', 'your-text-domain'),
        'menu_name'          => __('Доктора', 'your-text-domain'),
        'parent_item_colon'  => __('Родительская запись:', 'your-text-domain'),
        'all_items'          => __('Все врачи', 'your-text-domain'),
        'view_item'          => __('Просмотр врача', 'your-text-domain'),
        'add_new_item'       => __('Добавить врача', 'your-text-domain'),
        'add_new'            => __('Новый врач', 'your-text-domain'),
        'edit_item'          => __('Редактировать врача', 'your-text-domain'),
        'update_item'        => __('Обновить врача', 'your-text-domain'),
        'search_items'       => __('Искать среди врачей', 'your-text-domain'),
        'not_found'          => __('Нет найденных врачей.', 'your-text-domain'),
        'not_found_in_trash' => __('Нет врачей в корзине.', 'your-text-domain'),
    );

    $args = array(
        'label'              => __('Врачи', 'your-text-domain'),
        'labels'             => $labels,
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'hierarchical'       => false,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'doctors'),
        'capability_type'    => 'post',
        'menu_position'      => null,
        'menu_icon'          => 'dashicons-admin-users',
    );

    register_post_type('doctor', $args);
}

add_action('init', 'my_register_cpt');

function create_specialization_taxonomy() {
    $labels = array(
        'name'                       => _x('Специализации', 'taxonomy general name', 'your-text-domain'),
        'singular_name'              => _x('Специализация', 'taxonomy singular name', 'your-text-domain'),
        'search_items'               => __('Искать специализацию', 'your-text-domain'),
        'popular_items'              => __('Популярные специализации', 'your-text-domain'),
        'all_items'                  => __('Все специализации', 'your-text-domain'),
        'parent_item'                => __('Родительская специализация', 'your-text-domain'),
        'parent_item_colon'          => __('Родительская специализация:', 'your-text-domain'),
        'edit_item'                  => __('Изменить специализацию', 'your-text-domain'),
        'update_item'                => __('Обновить специализацию', 'your-text-domain'),
        'add_new_item'               => __('Добавить новую специализацию', 'your-text-domain'),
        'new_item_name'              => __('Новая специализация', 'your-text-domain'),
        'separate_items_with_commas' => __('Разделять специализации запятыми', 'your-text-domain'),
        'add_or_remove_items'        => __('Добавлять или удалять специализации', 'your-text-domain'),
        'choose_from_most_used'      => __('Выбрать из популярных специализаций', 'your-text-domain'),
        'not_found'                  => __('Специализаций не найдено.', 'your-text-domain'),
        'no_terms'                   => __('Нет специализированных специальностей.', 'your-text-domain'),
        'items_list_navigation'     => __('Навигация по списку специализаций', 'your-text-domain'),
        'items_list'                 => __('Список специализаций', 'your-text-domain'),
        'most_used'                  => __('Самые используемые специализации', 'your-text-domain'),
        'back_to_items'              => __('Вернуться к списку специализаций', 'your-text-domain'),
    );

    $args = array(
        'hierarchical'          => true,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'query_var'             => true,
        'rewrite'               => array('slug' => 'specialization'),
    );

    register_taxonomy('specialization', array('doctor'), $args);
}
add_action('init', 'create_specialization_taxonomy');

function create_city_taxonomy() {
    $labels = array(
        'name'                       => _x('Города', 'taxonomy general name', 'your-text-domain'),
        'singular_name'              => _x('Город', 'taxonomy singular name', 'your-text-domain'),
        'search_items'               => __('Искать город', 'your-text-domain'),
        'popular_items'              => __('Популярные города', 'your-text-domain'),
        'all_items'                  => __('Все города', 'your-text-domain'),
        'parent_item'                => __('Родительский город', 'your-text-domain'),
        'parent_item_colon'          => __('Родительский город:', 'your-text-domain'),
        'edit_item'                  => __('Изменить город', 'your-text-domain'),
        'update_item'                => __('Обновить город', 'your-text-domain'),
        'add_new_item'               => __('Добавить новый город', 'your-text-domain'),
        'new_item_name'              => __('Новый город', 'your-text-domain'),
        'separate_items_with_commas' => __('Разделять города запятыми', 'your-text-domain'),
        'add_or_remove_items'        => __('Добавлять или удалять города', 'your-text-domain'),
        'choose_from_most_used'      => __('Выбрать из популярных городов', 'your-text-domain'),
        'not_found'                  => __('Городов не найдено.', 'your-text-domain'),
        'no_terms'                   => __('Нет зарегистрированных городов.', 'your-text-domain'),
        'items_list_navigation'     => __('Навигация по списку городов', 'your-text-domain'),
        'items_list'                 => __('Список городов', 'your-text-domain'),
        'most_used'                  => __('Самые используемые города', 'your-text-domain'),
        'back_to_items'              => __('Вернуться к списку городов', 'your-text-domain'),
    );

    $args = array(
        'hierarchical'          => false,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'query_var'             => true,
        'rewrite'               => array('slug' => 'city'),
    );

    register_taxonomy('city', array('doctor'), $args);
}
add_action('init', 'create_city_taxonomy');



function add_doctor_metaboxes() {
    add_meta_box(
        'doctor_info',                    
        __('Информация о враче', 'your-text-domain'), 
        'render_doctor_metabox',          
        'doctor',                         
        'normal',                         
        'high'                           
    );
}
add_action('add_meta_boxes', 'add_doctor_metaboxes');

function render_doctor_metabox($post) {
    $experience = get_post_meta($post->ID, 'doctor_experience', true);
    $price_from = get_post_meta($post->ID, 'doctor_price_from', true);
    $rating = get_post_meta($post->ID, 'doctor_rating', true);

    echo '<table>';
    echo '<tr><td>' . __('Стаж врача', 'your-text-domain') . ':</td><td><input type="number" min="0" step="1" value="' . esc_attr($experience) . '" name="doctor_experience"></td></tr>';
    echo '<tr><td>' . __('Цена от', 'your-text-domain') . ':</td><td><input type="number" min="0" step="any" placeholder="Сумма" value="' . esc_attr($price_from) . '" name="doctor_price_from"></td></tr>';
    echo '<tr><td>' . __('Рейтинг', 'your-text-domain') . ':</td><td>';

    for ($i = 0; $i <= 5; $i++) {
        printf('<input type="radio" name="doctor_rating" value="%d"%s>%d ',
           $i,
           checked($i, $rating, false),
            $i
        );
    }

    echo '</td></tr>';
    echo '</table>';

    wp_nonce_field(basename(__FILE__), 'doctor_fields_nonce');
}

function save_doctor_metadata($post_id) {
    if (!isset($_POST['doctor_fields_nonce']) || !wp_verify_nonce($_POST['doctor_fields_nonce'], basename(__FILE__))) return;

    if ('doctor' === $_POST['post_type'] && current_user_can('edit_post', $post_id)) {

        $experience = absint(sanitize_text_field($_POST['doctor_experience']));
        $price_from = floatval(sanitize_text_field($_POST['doctor_price_from']));
        $rating = intval(sanitize_text_field($_POST['doctor_rating']));

        update_post_meta($post_id, 'doctor_experience', $experience);
        update_post_meta($post_id, 'doctor_price_from', $price_from);
        update_post_meta($post_id, 'doctor_rating', $rating);
    }
}
add_action('save_post', 'save_doctor_metadata');