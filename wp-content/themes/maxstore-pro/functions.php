<?php
////////////////////////////////////////////////////////////////////
// Settig Theme-options
////////////////////////////////////////////////////////////////////
include_once( trailingslashit( get_template_directory() ) . 'lib/plugin-activation.php' );
include_once( trailingslashit( get_template_directory() ) . 'lib/theme-config.php' );
include_once( trailingslashit( get_template_directory() ) . 'lib/metaboxes.php' );
include_once( trailingslashit( get_template_directory() ) . 'lib/update-notifier.php' ); // theme update notifier
require_once( trailingslashit( get_template_directory() ) . 'lib/shortcodes.php' );
require_once( trailingslashit( get_template_directory() ) . 'lib/extras.php' ); // pro features
include_once( trailingslashit( get_template_directory() ) . 'lib/include-kirki.php' );

add_action( 'after_setup_theme', 'maxstore_pro_setup' );

if ( !function_exists( 'maxstore_pro_setup' ) ) :

	function maxstore_pro_setup() {
		// Theme lang
		load_theme_textdomain( 'maxstore', get_template_directory() . '/languages' );

		// Add Title Tag Support
		add_theme_support( 'title-tag' );

		// Register Menus
		register_nav_menus(
		array(
			'main_menu'		 => __( 'Main Menu', 'maxstore' ),
			'footer_menu'	 => __( 'Footer Menu', 'maxstore' ),
		)
		);

		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 300, 300, true );
		add_image_size( 'maxstore-recent', 640, 280, true );
		add_image_size( 'maxstore-single', 848, 400, true );
		add_image_size( 'maxstore-home-top', 300, 300, true );
		add_image_size( 'maxstore-category', 600, 600, true );
		add_image_size( 'maxstore-widget', 60, 60, true );
		add_image_size( 'maxstore-carousel', 260, 332, true );
		add_image_size( 'maxstore-slider', 1140, 488, true );

		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'woocommerce' );
		if ( get_theme_mod( 'woo_gallery_zoom', 0 ) == 1 ) {
			add_theme_support( 'wc-product-gallery-zoom' );
		}
		if ( get_theme_mod( 'woo_gallery_lightbox', 1 ) == 1 ) {
			add_theme_support( 'wc-product-gallery-lightbox' );
		}
		if ( get_theme_mod( 'woo_gallery_slider', 0 ) == 1 ) {
			add_theme_support( 'wc-product-gallery-slider' );
		}
	}

endif;

////////////////////////////////////////////////////////////////////
// Enqueue Styles (normal style.css and bootstrap.css)
////////////////////////////////////////////////////////////////////
function maxstore_pro_theme_stylesheets() {
	wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/css/bootstrap.css', array(), '3.3.4', 'all' );
	wp_enqueue_style( 'maxstore-stylesheet', get_stylesheet_uri(), array(), '2.3.1', 'all' );
	// load Font Awesome css
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/css/font-awesome.min.css', array(), '4.7.0' );
	wp_enqueue_style( 'flexslider', get_template_directory_uri() . '/css/flexslider.css', array(), '2.6.3' );
}

add_action( 'wp_enqueue_scripts', 'maxstore_pro_theme_stylesheets' );

//Editor Style
add_editor_style( 'css/editor-style.css' );

////////////////////////////////////////////////////////////////////
// Register Bootstrap JS with jquery
////////////////////////////////////////////////////////////////////
function maxstore_pro_theme_js() {

    wp_enqueue_script( 'jquery' );


    wp_enqueue_script( 'bootstrap', get_template_directory_uri() . '/js/bootstrap.js', array( 'jquery' ), '3.3.4', true );

    wp_enqueue_script( 'masonry' );

    wp_enqueue_script( 'maxstore-theme-js', get_template_directory_uri() . '/js/customscript.js', array( 'jquery', 'flexslider', 'masonry' ), '2.3.1', true );


    wp_localize_script( 'maxstore-theme-js', 'objectL10n', array(
        'compare' => esc_html__( 'Compare Product', 'maxstore' ),
        'qview' => esc_html__( 'Quick View', 'maxstore' ),
    ) );


}

add_action( 'wp_enqueue_scripts', 'maxstore_pro_theme_js' );


add_action( 'wp_enqueue_scripts', 'maxstore_pro_theme_js' );


////////////////////////////////////////////////////////////////////
// Register Custom Navigation Walker include custom menu widget to use walkerclass
////////////////////////////////////////////////////////////////////

require_once('lib/wp_bootstrap_navwalker.php');

////////////////////////////////////////////////////////////////////
// Register Widgets
////////////////////////////////////////////////////////////////////

require_once( 'lib/widgets.php' );


////////////////////////////////////////////////////////////////////
// Register Widgets
////////////////////////////////////////////////////////////////////

add_action( 'widgets_init', 'maxstore_pro_widgets_init' );

function maxstore_pro_widgets_init() {
	register_sidebar(
	array(
		'name'			 => __( 'Homepage Sidebar', 'maxstore' ),
		'id'			 => 'maxstore-home-sidebar',
		'before_widget'	 => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'	 => '</aside>',
		'before_title'	 => '<h3 class="widget-title">',
		'after_title'	 => '</h3>',
	) );
	register_sidebar(
	array(
		'name'			 => __( 'Top Bar Section', 'maxstore' ),
		'id'			 => 'maxstore-topbar-area',
		'description'	 => __( 'Top Bar section for language or currency switcher. Use carefully!', 'maxstore' ),
		'before_widget'	 => '<div id="%1$s" class="widget %2$s">',
		'after_widget'	 => '</div>',
		'before_title'	 => '<h3 class="widget-title">',
		'after_title'	 => '</h3>',
	) );
	register_sidebar(
	array(
		'name'			 => __( 'Right Sidebar', 'maxstore' ),
		'id'			 => 'maxstore-right-sidebar',
		'before_widget'	 => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'	 => '</aside>',
		'before_title'	 => '<h3 class="widget-title">',
		'after_title'	 => '</h3>',
	) );

	register_sidebar(
	array(
		'name'			 => __( 'Left Sidebar', 'maxstore' ),
		'id'			 => 'maxstore-left-sidebar',
		'before_widget'	 => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'	 => '</aside>',
		'before_title'	 => '<h3 class="widget-title">',
		'after_title'	 => '</h3>',
	) );
	register_sidebar(
	array(
		'name'			 => __( 'Footer Section', 'maxstore' ),
		'id'			 => 'maxstore-footer-area',
		'description'	 => __( 'Content Footer Section', 'maxstore' ),
		'before_widget'	 => '<div id="%1$s" class="widget %2$s col-md-' . absint( get_theme_mod( 'footer-sidebar-size', 3 ) ) . '">',
		'after_widget'	 => '</div>',
		'before_title'	 => '<h3 class="widget-title">',
		'after_title'	 => '</h3>',
	) );

	register_widget( 'maxstore_pro_posts_widget' );
	register_widget( 'Bootstrap_Collapse_Menu' );
}

////////////////////////////////////////////////////////////////////
// Register hook and action to set Main content area col-md- width based on sidebar declarations
////////////////////////////////////////////////////////////////////

add_action( 'maxstore_pro_main_content_width_hook', 'maxstore_pro_main_content_width_columns' );

function maxstore_pro_main_content_width_columns() {

	$columns = '12';

	if ( get_theme_mod( 'rigth-sidebar-check', 1 ) != 0 ) {
		$columns = $columns - absint( get_theme_mod( 'right-sidebar-size', 3 ) );
	}

	if ( get_theme_mod( 'left-sidebar-check', 0 ) != 0 ) {
		$columns = $columns - absint( get_theme_mod( 'left-sidebar-size', 3 ) );
	}

	echo $columns;
}

function maxstore_pro_main_content_width() {
	do_action( 'maxstore_pro_main_content_width_hook' );
}

////////////////////////////////////////////////////////////////////
// Theme Info page
////////////////////////////////////////////////////////////////////

if ( is_admin() ) {
	require_once( trailingslashit( get_template_directory() ) . 'lib/welcome/welcome-screen.php' );
}

////////////////////////////////////////////////////////////////////
// Set Content Width
////////////////////////////////////////////////////////////////////

function maxstore_pro_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'maxstore_pro_content_width', 800 );
}
add_action( 'after_setup_theme', 'maxstore_pro_content_width', 0 );

////////////////////////////////////////////////////////////////////
// Schema.org microdata
////////////////////////////////////////////////////////////////////
function maxstore_pro_tag_schema() {
	$schema = 'http://schema.org/';

	// Is single post

	if ( is_single() ) {
		$type = 'WebPage';
	}
	// Is author page
	elseif ( is_author() ) {
		$type = 'ProfilePage';
	}

	// Is search results page
	elseif ( is_search() ) {
		$type = 'SearchResultsPage';
	} else {
		$type = 'WebPage';
	}

	echo 'itemscope itemtype="' . $schema . $type . '"';
}

if ( !function_exists( 'maxstore_pro_breadcrumb' ) ) :

////////////////////////////////////////////////////////////////////
// Breadcrumbs
////////////////////////////////////////////////////////////////////
	function maxstore_pro_breadcrumb() {
		global $post, $wp_query;

		// schema link

		$schema_link = 'http://data-vocabulary.org/Breadcrumb';
		$home		 = esc_html__( 'Home', 'maxstore' );
		$delimiter	 = ' &raquo; ';
		$homeLink	 = home_url();
		if ( is_home() || is_front_page() ) {

			// no need for breadcrumbs in homepage
		} else {
			echo '<div id="breadcrumbs" >';
			echo '<div class="breadcrumbs-inner text-right">';

			// main breadcrumbs lead to homepage

			echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( $homeLink ) . '">' . '<i class="fa fa-home"></i><span itemprop="title">' . $home . '</span>' . '</a></span>' . $delimiter . ' ';

			// if blog page exists

			if ( 'page' == get_option( 'show_on_front' ) && get_option( 'page_for_posts' ) && is_singular( 'post' ) ) {
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ) . '">' . '<span itemprop="title">' . esc_html__( 'Blog', 'maxstore' ) . '</span></a></span>' . $delimiter . ' ';
			}

			if ( is_category() ) {
				$thisCat = get_category( get_query_var( 'cat' ), false );
				if ( $thisCat->parent != 0 ) {
					$category_link = get_category_link( $thisCat->parent );
					echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( $category_link ) . '">' . '<span itemprop="title">' . get_cat_name( $thisCat->parent ) . '</span>' . '</a></span>' . $delimiter . ' ';
				}

				$category_id	 = get_cat_ID( single_cat_title( '', false ) );
				$category_link	 = get_category_link( $category_id );
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( $category_link ) . '">' . '<span itemprop="title">' . single_cat_title( '', false ) . '</span>' . '</a></span>';
			} elseif ( is_single() && !is_attachment() ) {
				if ( get_post_type() != 'post' ) {
					$post_type	 = get_post_type_object( get_post_type() );
					$link		 = get_post_type_archive_link( get_post_type() );
					if ( $link ) {
						printf( '<span><a href="%s">%s</a></span>', esc_url( $link ), $post_type->labels->name );
						echo ' ' . $delimiter . ' ';
					}
					echo get_the_title();
				} else {
					$category = get_the_category();
					if ( $category ) {
						foreach ( $category as $cat ) {
							echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . '<span itemprop="title">' . $cat->name . '</span>' . '</a></span>' . $delimiter . ' ';
						}
					}

					echo get_the_title();
				}
			} elseif ( !is_single() && !is_page() && get_post_type() != 'post' && !is_404() && !is_search() ) {
				$post_type = get_post_type_object( get_post_type() );
				echo $post_type->labels->singular_name;
			} elseif ( is_attachment() ) {
				$parent = get_post( $post->post_parent );
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_permalink( $parent ) ) . '">' . '<span itemprop="title">' . $parent->post_title . '</span>' . '</a></span>';
				echo ' ' . $delimiter . ' ' . get_the_title();
			} elseif ( is_page() && !$post->post_parent ) {
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_permalink() ) . '">' . '<span itemprop="title">' . get_the_title() . '</span>' . '</a></span>';
			} elseif ( is_page() && $post->post_parent ) {
				$parent_id	 = $post->post_parent;
				$breadcrumbs = array();
				while ( $parent_id ) {
					$page			 = get_page( $parent_id );
					$breadcrumbs[]	 = '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_permalink( $page->ID ) ) . '">' . '<span itemprop="title">' . get_the_title( $page->ID ) . '</span>' . '</a></span>';
					$parent_id		 = $page->post_parent;
				}

				$breadcrumbs = array_reverse( $breadcrumbs );
				for ( $i = 0; $i < count( $breadcrumbs ); $i++ ) {
					echo $breadcrumbs[ $i ];
					if ( $i != count( $breadcrumbs ) - 1 )
						echo ' ' . $delimiter . ' ';
				}

				echo $delimiter . '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_permalink() ) . '">' . '<span itemprop="title">' . the_title_attribute( 'echo=0' ) . '</span>' . '</a></span>';
			}
			elseif ( is_tag() ) {
				$tag_id = get_term_by( 'name', single_cat_title( '', false ), 'post_tag' );
				if ( $tag_id ) {
					$tag_link = get_tag_link( $tag_id->term_id );
				}

				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( $tag_link ) . '">' . '<span itemprop="title">' . single_cat_title( '', false ) . '</span>' . '</a></span>';
			} elseif ( is_author() ) {
				global $author;
				$userdata = get_userdata( $author );
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_author_posts_url( $userdata->ID ) ) . '">' . '<span itemprop="title">' . $userdata->display_name . '</span>' . '</a></span>';
			} elseif ( is_404() ) {
				echo esc_html__( 'Error 404', 'maxstore' );
			} elseif ( is_search() ) {
				echo esc_html__( 'Search results for', 'maxstore' ) . ' ' . get_search_query();
			} elseif ( is_day() ) {
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_year_link( get_the_time( 'Y' ) ) ) . '">' . '<span itemprop="title">' . get_the_time( 'Y' ) . '</span>' . '</a></span>' . $delimiter . ' ';
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ) ) . '">' . '<span itemprop="title">' . get_the_time( 'F' ) . '</span>' . '</a></span>' . $delimiter . ' ';
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_day_link( get_the_time( 'Y' ), get_the_time( 'm' ), get_the_time( 'd' ) ) ) . '">' . '<span itemprop="title">' . get_the_time( 'd' ) . '</span>' . '</a></span>';
			} elseif ( is_month() ) {
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_year_link( get_the_time( 'Y' ) ) ) . '">' . '<span itemprop="title">' . get_the_time( 'Y' ) . '</span>' . '</a></span>' . $delimiter . ' ';
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ) ) . '">' . '<span itemprop="title">' . get_the_time( 'F' ) . '</span>' . '</a></span>';
			} elseif ( is_year() ) {
				echo '<span itemscope itemtype="' . esc_url( $schema_link ) . '"><a itemprop="url" href="' . esc_url( get_year_link( get_the_time( 'Y' ) ) ) . '">' . '<span itemprop="title">' . get_the_time( 'Y' ) . '</span>' . '</a></span>';
			}

			if ( get_query_var( 'paged' ) ) {
				if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() )
					echo ' (';
				echo esc_html__( 'Page', 'maxstore' ) . ' ' . get_query_var( 'paged' );
				if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() )
					echo ')';
			}

			echo '</div></div>';
		}
	}

endif;

////////////////////////////////////////////////////////////////////
// Social links
////////////////////////////////////////////////////////////////////
if ( !function_exists( 'maxstore_pro_social_links' ) ) :

	/**
	 * This function is for social links display on header
	 *
	 * Get links through Theme Options
	 */
	function maxstore_pro_social_links() {
		$twp_social_links	 = array( 
			'twp_social_facebook'	 => 'facebook',
			'twp_social_twitter'	 => 'twitter', 
			'twp_social_google'		 => 'google-plus',
			'twp_social_instagram'	 => 'instagram',
			'twp_social_pin'		 => 'pinterest',
			'twp_social_youtube'	 => 'youtube',
			'twp_social_reddit'		 => 'reddit',
			'twp_social_linkedin'	 => 'linkedin',
			'twp_social_skype'		 => 'skype',
			'twp_social_vimeo'		 => 'vimeo',
			'twp_social_flickr'		 => 'flickr',
			'twp_social_dribble'	 => 'dribbble',
			'twp_social_envelope-o'	 => 'envelope-o',
			'twp_social_rss'		 => 'rss',
			'twp_social_vk'			 => 'vk',
		);
		?>
		<div class="social-links">
			<ul>
				<?php
				$i					 = 0;
				$twp_links_output	 = '';
				foreach ( $twp_social_links as $key => $value ) {
					$link = get_theme_mod( $key, '' );
					if ( !empty( $link ) ) {
						if ( $key == 'twp_social_envelope-o' ) {
						$twp_links_output .= '<li><a href="' . esc_url( $link ) . '" ><i class="fa fa-' . strtolower( $value ) . '"></i></a></li>';	
						} else {
						$twp_links_output .= '<li><a href="' . esc_url( $link ) . '" target="_blank"><i class="fa fa-' . strtolower( $value ) . '"></i></a></li>';
						}
					}
					$i++;
				}
				echo $twp_links_output;
				?>
			</ul>
		</div><!-- .social-links -->
		<?php
	}

endif;

////////////////////////////////////////////////////////////////////
// WooCommerce section
////////////////////////////////////////////////////////////////////
if ( class_exists( 'WooCommerce' ) ) {

////////////////////////////////////////////////////////////////////
// WooCommerce header cart
////////////////////////////////////////////////////////////////////


////////////////////////////////////////////////////////////////////
// Change number of products displayed per page
////////////////////////////////////////////////////////////////////  
	add_filter( 'loop_shop_per_page', 'maxstore_pro_new_loop_shop_per_page', 20 );

	function maxstore_pro_new_loop_shop_per_page( $cols ) {
	  // $cols contains the current number of products per page based on the value stored on Options -> Reading
	  // Return the number of products you wanna show per page.
	  $cols = absint( get_theme_mod( 'archive_number_products', 24 ) );
	  return $cols;
	}
////////////////////////////////////////////////////////////////////
// Change number of products per row
////////////////////////////////////////////////////////////////////
	add_filter( 'loop_shop_columns', 'maxstore_pro_loop_columns' );
	if ( !function_exists( 'maxstore_pro_loop_columns' ) ) {

		function maxstore_pro_loop_columns() {
			return absint( get_theme_mod( 'archive_number_columns', 4 ) );
		}

	}


////////////////////////////////////////////////////////////////////
// Secondary image hover function
////////////////////////////////////////////////////////////////////  
	if ( get_theme_mod( 'woo_second_img', 0 ) != 0 ) {
		add_action( 'woocommerce_before_shop_loop_item_title', 'maxstore_pro_woocommerce_template_loop_second_product_thumbnail', 11 );
		add_filter( 'post_class', 'maxstore_pro_product_has_gallery' );

		// Add maxstore-has-gallery class to products that have a gallery
		function maxstore_pro_product_has_gallery( $classes ) {
			global $product;
			$post_type = get_post_type( get_the_ID() );
			if ( !is_admin() ) {
				if ( $post_type == 'product' ) {
					if (function_exists('get_gallery_image_ids')) { // WC3 backward compatibility - will be removed in the future
						$attachment_ids = $product->get_gallery_image_ids();
					} else {
						$attachment_ids = $product->get_gallery_image_ids();	
					}
					if ( $attachment_ids ) {
						$classes[] = 'maxstore-has-gallery';
					}
				}
			}
			return $classes;
		}

		// Display the second thumbnails
		function maxstore_pro_woocommerce_template_loop_second_product_thumbnail() {
			global $product, $woocommerce;
			if (function_exists('get_gallery_image_ids')) { // WC3 backward compatibility - will be removed in the future
				$attachment_ids = $product->get_gallery_image_ids();
			} else {
				$attachment_ids = $product->get_gallery_image_ids();	
			}
			if ( $attachment_ids ) {
				$secondary_image_id	 = $attachment_ids[ '0' ];
				echo wp_get_attachment_image( $secondary_image_id, 'shop_catalog', '', $attr = array( 'class' => 'secondary-image attachment-shop-catalog' ) );
			}
		}

	}
	
	function maxstore_pro_woocommerce_breadcrumbs() {
		return array(
				'delimiter'   => ' &raquo; ',
				'wrap_before' => '<div id="breadcrumbs" ><div class="breadcrumbs-inner text-right">',
				'wrap_after'  => '</div></div>',
				'before'      => '',
				'after'       => '',
				'home'        => esc_html_x( 'Home', 'woocommerce breadcrumb', 'maxstore' ),
			);
	}
	
	add_filter( 'woocommerce_breadcrumb_defaults', 'maxstore_pro_woocommerce_breadcrumbs' );
}
////////////////////////////////////////////////////////////////////
// WooCommerce end
////////////////////////////////////////////////////////////////////

if ( !function_exists( 'maxstore_pro_entry_publisher' ) ) {

	function maxstore_pro_entry_publisher() {
		$image_id		 = attachment_url_to_postid( get_theme_mod( 'header-logo' ) );
		$img			 = wp_get_attachment_image_src( $image_id, 'full' );
		$publisher		 = 'https://schema.org/Organization';
		$publisher_name	 = get_bloginfo( 'name', 'display' );
		$logo			 = get_theme_mod( 'header-logo' );
		$logo_width		 = $img[ 1 ];
		$logo_height	 = $img[ 2 ];

		if ( !isset( $publisher ) || !isset( $logo ) || !isset( $publisher_name ) ) {
			return;
		}
		printf( '<div itemprop="publisher" itemscope itemtype="%s">', esc_url( $publisher ) );
		echo '<div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">';
		printf( '<meta itemprop="url" content="%s">', esc_url( $logo ) );
		printf( '<meta itemprop="width" content="%d">', esc_attr( $logo_width ) );
		printf( '<meta itemprop="height" content="%d">', esc_attr( $logo_height ) );
		echo '</div>';
		printf( '<meta itemprop="name" content="%s">', esc_attr( $publisher_name ) );
		echo '</div>';
	}

}






// 添加自定义样式和脚本
// add_action( 'wp_footer', 'custom_vat_amount_style_and_script' );
function custom_vat_amount_style_and_script() {
    echo '<style>
    .vat-amount {
        font-style: italic; /* 斜体 */
        font-weight: normal; /* 非粗体 */
        font-family: "Avenir", sans-serif; /* Avenir 字体 */
        background-color: #90EE90; /* 浅红色背景 */
        padding: 2px 4px; /* 内边距 */
        border-radius: 3px; /* 圆角边框 */
        display: inline-block;
    }
    </style>';

    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var priceElements = document.querySelectorAll(".price"); // 找到所有价格元素
        priceElements.forEach(function(element) {
            var vatAmount = element.querySelector(".vat-amount");
            if (vatAmount) {
                var vatFontSize = window.getComputedStyle(element).fontSize; // 获取 VAT 价格的字体大小
                var newFontSize = parseFloat(vatFontSize) * 0.7 + "px"; // 将字体大小调整为 VAT 字体的 70%
                vatAmount.style.fontSize = newFontSize; // 设置 VAT 价格字体大小为 70%
            }
        });
    });
    </script>';
}






// 添加自定义CSS样式
add_action( 'wp_head', 'custom_sales_count_style' );
function custom_sales_count_style() {
    echo '<style>
    .product-sales-count {
        font-size: 14px; /* 设置字体大小 */
        font-weight: normal; /* 正常字体重量 */
        font-style: italic; /* 斜体 */
        color: #555555; /* 深灰色字体 */
        margin-top: 5px; /* 增加与标题的间距 */
    }

    .sales-count-thumbnail {
        font-size: 12px; /* 缩略图下方销量字体大小 */
        font-weight: normal; /* 正常字体重量 */
        font-style: italic; /* 斜体 */
        color: #555555; /* 深灰色字体 */
        
    }
    </style>';
}


update_option( 'admin_email', 'contact@elfcams.com' );



