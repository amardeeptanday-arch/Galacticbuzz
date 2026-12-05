<?php
/**
 * Galactic Buzz theme functions: setup, fonts and scripts, SEO tags and the
 * small helpers every template uses.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GB_VERSION', '2.0.0' );

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/components.php';
require_once get_template_directory() . '/inc/visuals.php';
require_once get_template_directory() . '/inc/team.php';
require_once get_template_directory() . '/inc/leads.php';
require_once get_template_directory() . '/inc/setup.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'gb-portrait', 800, 1000, true );
} );

/**
 * Google Fonts: Archivo (display and text), Instrument Serif italic (accent
 * phrase), JetBrains Mono (labels and data). One request, display=swap.
 */
function gb_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..800&family=Instrument+Serif:ital@1&family=JetBrains+Mono:wght@400;500&display=swap';
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'gb-fonts', gb_fonts_url(), array(), null );
	wp_enqueue_style( 'gb-site', get_template_directory_uri() . '/assets/css/site.css', array( 'gb-fonts' ), GB_VERSION );
	wp_enqueue_script( 'gb-site', get_template_directory_uri() . '/assets/js/site.js', array(), GB_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'gb-site', 'GB', array(
		'ajax'  => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'gb_lead' ),
		'email' => gb_mod( 'contact_email' ),
	) );
	// The theme has no blocks on the front end; skip the block library styles.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/**
 * URL of a site page, optionally with an in-page anchor. Already escaped.
 */
function gb_url( $slug = '', $anchor = '' ) {
	$url = home_url( $slug ? '/' . $slug . '/' : '/' );
	return esc_url( $anchor ? $url . '#' . $anchor : $url );
}

/**
 * Inline SVG icon from the sprite in template-parts/sprite.php.
 */
function gb_icon( $id, $size = 0, $class = '' ) {
	$dims = $size ? ' width="' . (int) $size . '" height="' . (int) $size . '"' : '';
	$cls  = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return '<svg' . $dims . $cls . ' aria-hidden="true" focusable="false"><use href="#i-' . esc_attr( $id ) . '"/></svg>';
}

/**
 * Theme setting with its default.
 */
function gb_mod( $key ) {
	$defaults = gb_mod_defaults();
	return get_theme_mod( 'gb_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Logo image URL (the lamp icon).
 */
function gb_logo_url( $size = 192 ) {
	return get_template_directory_uri() . '/assets/img/logo-' . ( 64 === (int) $size ? '64' : '192' ) . '.png';
}

/**
 * Current page slug, used to mark the active menu item and pick SEO text.
 */
function gb_current() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_404() ) {
		return '404';
	}
	$post = get_queried_object();
	return ( $post && isset( $post->post_name ) ) ? $post->post_name : '';
}

/**
 * SEO title and description per page (CONTENT.md).
 */
function gb_seo() {
	return array(
		'home'           => array( 'Galactic Buzz | Your embedded GTM team for B2B service firms', 'LinkedIn outreach, cold email, cold calling and content, run by our team under your name. You get the conversations. The relationships stay yours.' ),
		'services'       => array( 'Services | LinkedIn, cold email, cold calling and content | Galactic Buzz', 'How we set up each channel: manual LinkedIn outreach from your profile, cold email from warmed domains, researched calls, positioning and CRM plumbing.' ),
		'who-we-serve'   => array( 'Who we serve | B2B service firms in the US, UK, UAE and Australia | Galactic Buzz', 'Outbound for offshore accounting firms, IT services, SaaS founders, fractional CFOs, design studios, data engineering, AI/ML and PropTech, selling into four markets.' ),
		'about'          => array( 'Team | The people behind your pipeline | Galactic Buzz', 'Galactic Buzz is a virtual BD team for B2B service firms. Meet the researchers, writers, callers and client leads who run outbound under your name.' ),
		'join'           => array( 'Work with us | Careers at Galactic Buzz', 'Join the team that runs outbound for B2B firms in the US, UK, UAE and Australia. Research, BD, calling, copywriting and client success roles.' ),
		'contact'        => array( 'Get started | Book a call with Galactic Buzz', 'Book a 30-minute call about your buyers, channels and first month, or send us a message. You\'ll talk to a person, not a sales script.' ),
		'find-a-partner' => array( 'Find a partner | Vetted accounting, data, AI and software firms | Galactic Buzz', 'Tell us the job. We check the firms and introduce up to three that fit: accounting outsourcing, data sourcing, agentic AI and SaaS development. Free for buyers.' ),
		'404'            => array( 'Page not found | Galactic Buzz', '' ),
	);
}

add_filter( 'pre_get_document_title', function ( $title ) {
	$seo = gb_seo();
	$cur = gb_current();
	return isset( $seo[ $cur ] ) ? $seo[ $cur ][0] : $title;
} );

add_filter( 'document_title_separator', function () {
	return '|';
} );

add_filter( 'wp_robots', function ( $robots ) {
	if ( is_404() ) {
		$robots['noindex'] = true;
	}
	return $robots;
} );

add_action( 'wp_head', function () {
	$seo  = gb_seo();
	$cur  = gb_current();
	$desc = isset( $seo[ $cur ] ) ? $seo[ $cur ][1] : '';
	$ttl  = isset( $seo[ $cur ] ) ? $seo[ $cur ][0] : wp_get_document_title();
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="Galactic Buzz">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $ttl ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:image" content="' . esc_url( get_template_directory_uri() . '/assets/img/og.png' ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	// Favicon from the theme, unless a Site Icon is set in Settings or the Customizer.
	if ( ! has_site_icon() ) {
		$img = get_template_directory_uri() . '/assets/img/';
		echo '<link rel="icon" href="' . esc_url( $img . 'favicon-32.png' ) . '" sizes="32x32" type="image/png">' . "\n";
		echo '<link rel="icon" href="' . esc_url( $img . 'logo-192.png' ) . '" sizes="192x192" type="image/png">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'apple-touch-icon.png' ) . '">' . "\n";
	}
	// The floating nav sits under the admin bar when logged in.
	if ( is_admin_bar_showing() ) {
		echo '<style>.site-nav{top:48px}@media (max-width:782px){.site-nav{top:58px}}</style>' . "\n";
	}
}, 2 );

/* The site uses no emoji images; skip WordPress's emoji script for faster pages. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
