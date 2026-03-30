<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.4.7' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'assets/css/editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( hello_elementor_display_header_footer() ) {
			wp_enqueue_style(
				'hello-elementor-header-footer',
				HELLO_THEME_STYLE_URL . 'header-footer.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';

// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

HelloTheme\Theme::instance();
//Crear proyectos
function registrar_proyectos() {
    register_post_type('proyectos', [
        'labels' => [
            'name'          => 'Proyectos',
            'singular_name' => 'Proyecto',
            'add_new'       => 'Añadir nuevo',
            'add_new_item'  => 'Añadir nuevo proyecto',
            'edit_item'     => 'Editar proyecto',
            'view_item'     => 'Ver proyecto',
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => ['title', 'editor', 'thumbnail'],
        'show_in_menu' => true,
    ]);
}
add_action('init', 'registrar_proyectos');

// Campo URL del proyecto
function agregar_metabox_url() {
    add_meta_box('url_proyecto', 'URL del Proyecto', 'render_metabox_url', 'proyectos', 'side');
}
add_action('add_meta_boxes', 'agregar_metabox_url');

function render_metabox_url($post) {
    $url = get_post_meta($post->ID, '_url_proyecto', true);
    echo '<input type="url" name="url_proyecto" value="' . esc_attr($url) . '" style="width:100%">';
}

function guardar_url_proyecto($post_id) {
    if (isset($_POST['url_proyecto'])) {
        update_post_meta($post_id, '_url_proyecto', sanitize_url($_POST['url_proyecto']));
    }
}
add_action('save_post', 'guardar_url_proyecto');

//Tarjetas proyectos
add_shortcode('lista_proyectos', function() {

    $query = new WP_Query([
        'post_type'      => 'proyectos',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    if (!$query->have_posts()) {
        return '<p>No hay proyectos disponibles.</p>';
    }

    $pagina_single = get_page_by_path('proyecto');

    ob_start();
    ?>

    <style>
    /* ── Grid ── */
    .proyectos-wrap {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #f5f7fa;
        padding: 60px 40px;
    }
    .proyectos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 28px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .proyecto-card {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        display: flex;
        flex-direction: column;
    }
    .proyecto-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.13);
    }


    .proyecto-card-img-wrap {
        position: relative;
        overflow: hidden;
        height: 210px;
    }
    .proyecto-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .proyecto-card:hover .proyecto-card-img-wrap img {
        transform: scale(1.05);
    }
    .proyecto-no-imagen {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #e0e7ff, #f0f4ff);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a0aec0;
        font-size: 14px;
    }


    .proyecto-card-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .proyecto-titulo {
        text-decoration: none;
        color: inherit;
    }
    .proyecto-card-body h3 {
        margin: 0 0 10px;
        font-size: 17px;
        font-weight: 700;
        color: #1a202c;
        line-height: 1.4;
        transition: color 0.2s;
    }
    .proyecto-titulo:hover h3 { color: #2563eb; }
    .proyecto-card-body p {
        color: #718096;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 20px;
        flex: 1;
    }


    .proyecto-botones {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: auto;
    }
    .btn-detalle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #eef2ff;
        color: #2563eb !important;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-detalle:hover { background: #e0e7ff; }
    .btn-ver {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #2563eb;
        color: #fff !important;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
    }
    .btn-ver:hover { background: #1d4ed8; }


    @media (max-width: 600px) {
        .proyectos-wrap { padding: 40px 16px; }
        .proyectos-grid { grid-template-columns: 1fr; }
    }
    </style>

    <div class="proyectos-wrap">
        <div class="proyectos-grid">
        <?php while ($query->have_posts()) : $query->the_post();

            $id          = get_the_ID();
            $titulo      = get_the_title();
            $descripcion = wp_trim_words(get_the_excerpt(), 18, '...');
            $url_externa = get_post_meta($id, '_url_proyecto', true);
            $imagen      = get_the_post_thumbnail_url($id, 'medium');
            $url_detalle = $pagina_single
                            ? add_query_arg('proyecto_id', $id, get_permalink($pagina_single->ID))
                            : '#';
        ?>

            <div class="proyecto-card">
                <a href="<?php echo esc_url($url_detalle); ?>" class="proyecto-card-img-wrap">
                    <?php if ($imagen): ?>
                        <img src="<?php echo esc_url($imagen); ?>" alt="<?php echo esc_attr($titulo); ?>">
                    <?php else: ?>
                        <div class="proyecto-no-imagen">Sin imagen</div>
                    <?php endif; ?>
                </a>
                <div class="proyecto-card-body">
                    <a href="<?php echo esc_url($url_detalle); ?>" class="proyecto-titulo">
                        <h3><?php echo esc_html($titulo); ?></h3>
                    </a>
                    <p><?php echo esc_html($descripcion); ?></p>
                    <div class="proyecto-botones">
                        <a href="<?php echo esc_url($url_detalle); ?>" class="btn-detalle">Ver detalle →</a>
                        <?php if ($url_externa): ?>
                            <a href="<?php echo esc_url($url_externa); ?>" target="_blank" rel="noopener noreferrer" class="btn-ver">Ver proyecto </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>

    <?php
    return ob_get_clean();
});


add_shortcode('proyecto_single', function() {

    $id = isset($_GET['proyecto_id']) ? intval($_GET['proyecto_id']) : 0;

    if (!$id) return '<p>Proyecto no encontrado.</p>';

    $post        = get_post($id);
    $titulo      = get_the_title($id);
    $imagen      = get_the_post_thumbnail_url($id, 'full');
    $descripcion = apply_filters('the_content', $post->post_content);
    $url_externa = get_post_meta($id, '_url_proyecto', true);
    $pagina_volver = get_page_by_path('proyectos-dos');
    $url_volver    = $pagina_volver ? get_permalink($pagina_volver->ID) : home_url('/');

    ob_start();
    ?>

    <style>

    .proyecto-single-wrap {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #f5f7fa;
        min-height: 100vh;
        padding: 60px 20px;
    }
    .proyecto-single {
        max-width: 860px;
        margin: 0 auto;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    }


    .proyecto-single-imagen {
        width: 100%;
        max-height: 420px;
        object-fit: cover;
        display: block;
    }

 
    .proyecto-single-content {
        padding: 40px 48px 48px;
    }
    .proyecto-single-volver {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #2563eb !important;
        text-decoration: none;
        margin-bottom: 28px;
        transition: gap 0.2s;
    }
    .proyecto-single-volver:hover { gap: 10px; }
    .proyecto-single-content h1 {
        font-size: 32px;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 24px;
        line-height: 1.3;
    }


    .proyecto-single-divider {
        width: 48px;
        height: 4px;
        background: #2563eb;
        border-radius: 4px;
        margin-bottom: 28px;
    }


    .proyecto-single-descripcion {
        font-size: 16px;
        line-height: 1.9;
        color: #4a5568;
        margin-bottom: 40px;
    }
    .proyecto-single-descripcion p { margin-bottom: 16px; }


    .btn-ver-proyecto {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 32px;
        background: #2563eb;
        color: #fff !important;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s, transform 0.2s;
    }
    .btn-ver-proyecto:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
    }

   
    @media (max-width: 600px) {
        .proyecto-single-content { padding: 28px 20px 36px; }
        .proyecto-single-content h1 { font-size: 24px; }
    }
    </style>

    <div class="proyecto-single-wrap">
        <div class="proyecto-single">

            <?php if ($imagen): ?>
                <img src="<?php echo esc_url($imagen); ?>"
                     alt="<?php echo esc_attr($titulo); ?>"
                     class="proyecto-single-imagen">
            <?php endif; ?>

            <div class="proyecto-single-content">

                <a href="<?php echo esc_url($url_volver); ?>" class="proyecto-single-volver">
                    ← Volver a proyectos
                </a>

                <h1><?php echo esc_html($titulo); ?></h1>
                <div class="proyecto-single-divider"></div>

                <div class="proyecto-single-descripcion">
                    <?php echo wp_kses_post($descripcion); ?>
                </div>

                <?php if ($url_externa): ?>
                    <a href="<?php echo esc_url($url_externa); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-ver-proyecto">
                        Ver proyecto ↗
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php
    return ob_get_clean();
});
