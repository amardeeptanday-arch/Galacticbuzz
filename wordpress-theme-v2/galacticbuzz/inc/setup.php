<?php
/**
 * Site setup: creates the site's pages, sets the homepage, turns on clean
 * URLs and adds the founder to Team.
 *
 * It runs when the theme is activated AND whenever the theme version changes
 * (uploading a zip with "Replace active with uploaded" does not count as an
 * activation in WordPress). It is safe to run any number of times: it only
 * adds what is missing and never duplicates or overwrites your pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_switch_theme', 'gb_setup_site' );

add_action( 'init', function () {
	if ( get_option( 'gb_setup_version' ) !== GB_VERSION ) {
		gb_setup_site();
	}
}, 20 );

function gb_setup_site() {
	// Mark first, so two requests arriving together don't both run it.
	update_option( 'gb_setup_version', GB_VERSION );

	$pages = array(
		'home'           => array( 'Home', '' ),
		'services'       => array( 'Services', '' ),
		'who-we-serve'   => array( 'Who we serve', '' ),
		'about'          => array( 'Team', '' ),
		'join'           => array( 'Work with us', '' ),
		'contact'        => array( 'Get started', '' ),
		'find-a-partner' => array( 'Find a partner', '' ),
		'privacy-policy' => array( 'Privacy policy', gb_privacy_text() ),
		'terms'          => array( 'Terms of use', gb_terms_text() ),
	);
	// v1 page titles that v2 renames, but only if nobody has changed them.
	$renames = array(
		'about'   => 'About',
		'contact' => 'Contact',
	);

	$ids = array();
	foreach ( $pages as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			$update       = array();
			if ( isset( $renames[ $slug ] ) && $renames[ $slug ] === $existing->post_title ) {
				$update['post_title'] = $p[0];
			}
			// WordPress ships an unpublished privacy draft; publish ours in its place.
			if ( 'privacy-policy' === $slug && 'publish' !== $existing->post_status ) {
				$update['post_status']  = 'publish';
				$update['post_title']   = $p[0];
				$update['post_content'] = $p[1];
			}
			// Refresh the legal text only if it is still word for word the v1 draft.
			if ( 'publish' === $existing->post_status && gb_is_v1_legal_text( $slug, $existing->post_content ) ) {
				$update['post_content'] = $p[1];
			}
			if ( $update ) {
				$update['ID'] = $existing->ID;
				wp_update_post( $update );
			}
			continue;
		}
		$new = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $p[0],
			'post_name'    => $slug,
			'post_content' => $p[1],
		) );
		if ( $new && ! is_wp_error( $new ) ) {
			$ids[ $slug ] = $new;
		}
	}

	// Set the homepage only if the site isn't already showing a static page.
	if ( ! empty( $ids['home'] ) && ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $ids['home'] );
	}
	if ( ! empty( $ids['privacy-policy'] ) && ! get_option( 'wp_page_for_privacy_policy' ) ) {
		update_option( 'wp_page_for_privacy_policy', (int) $ids['privacy-policy'] );
	}

	// Clean URLs such as /services/ instead of /?page_id=12.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	// Start the team with the founder; add everyone else under Team.
	$has_team = get_posts( array( 'post_type' => 'gb_team', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( ! $has_team ) {
		$id = wp_insert_post( array(
			'post_type'    => 'gb_team',
			'post_status'  => 'publish',
			'post_title'   => 'Amardeep Tanday',
			'post_content' => 'Started Galactic Buzz to give B2B service firms the outbound engine that big sales teams have, without losing the relationships.',
			'menu_order'   => 0,
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'gb_role', 'Founder' );
			update_post_meta( $id, 'gb_ask', 'Outbound strategy, Client playbooks' );
		}
	}

	// Remove WordPress's untouched sample content so it doesn't show up in search results.
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && false !== strpos( $sample->post_content, 'This is an example page' ) ) {
		wp_trash_post( $sample->ID );
	}
	$hello = get_posts( array( 'name' => 'hello-world', 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1 ) );
	if ( $hello && false !== strpos( $hello[0]->post_content, 'Welcome to WordPress' ) ) {
		wp_trash_post( $hello[0]->ID );
	}

	flush_rewrite_rules();
}

/**
 * True when a legal page still holds the unedited v1 starter text (ignoring
 * its date and contact line), so v2 can safely swap in the updated text.
 */
function gb_is_v1_legal_text( $slug, $content ) {
	$v1 = array(
		'privacy-policy' => '4af73e68be916db2fec5b99e4ece90b9',
		'terms'          => 'ebc11d992b746acfbeafe4039addd750',
	);
	if ( ! isset( $v1[ $slug ] ) ) {
		return false;
	}
	$c = preg_replace( '/Last updated: [^.]*\./', 'Last updated: .', (string) $content );
	$c = preg_replace( '#<!-- wp:paragraph --><p>(Questions about this policy: )?[^<]*</p><!-- /wp:paragraph -->$#', '', trim( $c ) );
	return md5( preg_replace( '/\s+/', ' ', $c ) ) === $v1[ $slug ];
}

function gb_privacy_text() {
	return '<!-- wp:paragraph --><p><em>Last updated: ' . esc_html( date_i18n( 'j F Y' ) ) . '. This is a starting draft. Please review it with your legal adviser before relying on it.</em></p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Who we are</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Galactic Buzz provides virtual business development services for B2B companies. This website, galacticbuzz.io, is operated by Galactic Buzz LLP. This policy explains what personal data we collect through it and how we use it.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>What we collect</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>When you fill in a form on this site we collect the details you enter, such as your name, work email, company, website and message. Our hosting provider also records standard technical data such as IP addresses in server logs.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>How we use it</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>We use your details to reply to you, arrange calls and provide the services you ask about. If you send a partner brief, we share it only with the firms on your shortlist, and only after you agree. If you apply for a role, we keep your application to consider you for current and future roles, and delete it on request.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>How long we keep it</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>We keep enquiries for as long as needed to respond and to run any work that follows, then delete them.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Your rights</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>You can ask us to see, correct or delete the personal data we hold about you. Email us and we will respond within 30 days.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Contact</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Questions about this policy: ' . esc_html( gb_mod( 'contact_email' ) ) . '</p><!-- /wp:paragraph -->';
}

function gb_terms_text() {
	return '<!-- wp:paragraph --><p><em>Last updated: ' . esc_html( date_i18n( 'j F Y' ) ) . '. This is a starting draft. Please review it with your legal adviser before relying on it.</em></p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Using this site</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>This website describes the services of Galactic Buzz and is operated by Galactic Buzz LLP. Content is for general information and may change without notice.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Services</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Any engagement with Galactic Buzz is governed by a separate written agreement. Nothing on this site is an offer or a guarantee of results.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Liability</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>To the extent permitted by law, Galactic Buzz LLP is not liable for losses arising from use of this website.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Contact</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>' . esc_html( gb_mod( 'contact_email' ) ) . '</p><!-- /wp:paragraph -->';
}
