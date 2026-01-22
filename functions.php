<?php
if ( ! function_exists( 'biz_fs' ) ) {
    // Create a helper function for easy SDK access.
    function biz_fs() {
        global $biz_fs;

        if ( ! isset( $biz_fs ) ) {
            // Include Freemius SDK.
            require_once dirname( __FILE__ ) . '/inc/freemius/start.php';

            $biz_fs = fs_dynamic_init( array(
                'id'                  => '23187',
                'slug'                => 'bizvera',
                'type'                => 'theme',
                'public_key'          => 'pk_29240149b4ada9fea9be00a9a340f',
                'is_premium'          => true,
                'premium_suffix'      => 'Premium',
                // If your theme is a serviceware, set this option to false.
                'has_premium_version' => true,
                'has_addons'          => false,
                'has_paid_plans'      => true,
                // Automatically removed in the free version. If you're not using the
                // auto-generated free version, delete this line before uploading to wp.org.
                'wp_org_gatekeeper'   => 'OA7#BoRiBNqdf52FvzEf!!074aRLPs8fspif$7K1#4u4Csys1fQlCecVcUTOs2mcpeVHi#C2j9d09fOTvbC0HloPT7fFee5WdS3G',
                'trial'               => array(
                    'days'               => 3,
                    'is_require_payment' => true,
                ),
                'menu'                => array(
                    'support'        => false,
                ),
            ) );
        }

        return $biz_fs;
    }

    // Init Freemius.
    biz_fs();
    // Signal that SDK was initiated.
    do_action( 'biz_fs_loaded' );
}

/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package bizvera
 * @since 1.0.0
 */

/**
 * Enqueue the CSS files.
 *
 * @since 1.0.0
 *
 * @return void
 */

if (! function_exists('bizvera_support')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */

	function bizvera_support()
	{

		add_editor_style(get_template_directory_uri() . '/assets/css/editor.css');

		load_theme_textdomain('bizvera', get_template_directory() . '/languages');

		// Add support for block styles.
		add_theme_support('wp-block-styles');

		// Add support for post thumbnails
		add_theme_support('post-thumbnails');
	}

endif;
add_action('after_setup_theme', 'bizvera_support');

function bizvera_styles()
{
	wp_enqueue_style(
		'bizvera-style',
		get_stylesheet_uri(),
		[],
		wp_get_theme()->get('Version')
	);

	wp_enqueue_style(
		'bizvera-font-awesome',
		get_template_directory_uri() . '/assets/css/font-awesome/css/all.css',
		[],
		wp_get_theme()->get('Version')
	);

	wp_enqueue_style('dashicons');
	wp_enqueue_script('bizora-main-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), '1.0.0', true);
	wp_enqueue_script('bizora-custom.js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'bizvera_styles');

// admin style
function bizvera_admin_styles()
{
	wp_enqueue_style(
		'bizvera-admin-style',
		get_template_directory_uri() . '/assets/css/theme-info.css',
		[],
		wp_get_theme()->get('Version')
	);
}
add_action('admin_enqueue_scripts', 'bizvera_admin_styles');

// enqueue dashicons
add_action('enqueue_block_assets', function (): void {
	wp_enqueue_style('dashicons');
});

function bizvera_excerpt_length( $length ) {

	if ( is_admin() ) {
		return $length;
	}
	return 20;
}
add_filter( 'excerpt_length', 'bizvera_excerpt_length' );


// add block patterns
require get_template_directory() . '/inc/block-patterns.php';

// tgm-plugin
require get_template_directory() . '/inc/tgm-plugin/tgmpa-hook.php';

/**
 * Register block styles.
 */

if (! function_exists('bizvera_block_styles')) :
	/**
	 * Register custom block styles
	 *
	 * @since bizverae
	 * @return void
	 */
	function bizvera_block_styles()
	{

		register_block_style(
			'core/paragraph',
			array(
				'name'         => 'admin-icon',
				'label'        => __('Admin Icon', 'bizvera'),
				/*
				 * Styles for the custom Arrow icon style of the Details block
				 */
				'inline_style' => '
				.is-style-admin-icon:before {
					content: "\f110";
					font-family: "dashicons";
				}
				.is-style-admin-icon span{
					display: none;
				}',
			)
		);
	}
endif;

add_action('init', 'bizvera_block_styles');


