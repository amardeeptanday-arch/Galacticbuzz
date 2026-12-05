<?php
/**
 * Team members: a "Team" section in the dashboard. Each member has a name
 * (title), a bio (the main text box), a photo (featured image) and the
 * fields in the "Member details" box.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'gb_team', array(
		'labels'       => array(
			'name'          => 'Team',
			'singular_name' => 'Team member',
			'add_new_item'  => 'Add team member',
			'edit_item'     => 'Edit team member',
			'all_items'     => 'All team members',
			'featured_image'     => 'Photo',
			'set_featured_image' => 'Set photo',
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-groups',
		'menu_position' => 21,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => false,
	) );
} );

add_filter( 'enter_title_here', function ( $text, $post ) {
	return 'gb_team' === $post->post_type ? 'Full name' : $text;
}, 10, 2 );

function gb_team_fields() {
	return array(
		'role'     => array( 'Role', 'e.g. Head of Research' ),
		'tz'       => array( 'Time zone', 'e.g. IST, ET, GMT' ),
		'linkedin' => array( 'LinkedIn URL', 'https://www.linkedin.com/in/…' ),
		'ask'      => array( 'Ask me about', 'Two or three topics, separated by commas' ),
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'gb_team_details', 'Member details', function ( $post ) {
		wp_nonce_field( 'gb_team_save', 'gb_team_nonce' );
		echo '<p style="color:#666">The name goes in the title, the bio in the main text box, and the photo under “Photo” on the right. Use the “Order” box to sort members.</p>';
		foreach ( gb_team_fields() as $key => $f ) {
			$val = get_post_meta( $post->ID, 'gb_' . $key, true );
			printf(
				'<p><label for="gb_%1$s"><strong>%2$s</strong></label><br><input type="text" class="widefat" id="gb_%1$s" name="gb_%1$s" value="%3$s" placeholder="%4$s"></p>',
				esc_attr( $key ),
				esc_html( $f[0] ),
				esc_attr( $val ),
				esc_attr( $f[1] )
			);
		}
	}, 'gb_team', 'normal', 'high' );
} );

add_action( 'save_post_gb_team', function ( $post_id ) {
	if ( ! isset( $_POST['gb_team_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gb_team_nonce'] ) ), 'gb_team_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( gb_team_fields() ) as $key ) {
		if ( isset( $_POST[ 'gb_' . $key ] ) ) {
			$raw = wp_unslash( $_POST[ 'gb_' . $key ] );
			$val = 'linkedin' === $key ? esc_url_raw( $raw ) : sanitize_text_field( $raw );
			update_post_meta( $post_id, 'gb_' . $key, $val );
		}
	}
} );

/**
 * Placeholder portrait used until a photo is uploaded: warm yellow with an
 * orbit line and a faint silhouette. Never a fake face.
 */
function gb_portrait_svg( $key ) {
	$id = 'g' . preg_replace( '/[^a-z0-9]/i', '', (string) $key );
	return '<svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><defs><linearGradient id="' . esc_attr( $id ) . '" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFF0A8"/><stop offset="1" stop-color="#FFD800"/></linearGradient></defs><rect width="400" height="500" fill="url(#' . esc_attr( $id ) . ')"/><ellipse cx="200" cy="215" rx="250" ry="78" fill="none" stroke="rgba(20,20,20,.08)" stroke-width="2" transform="rotate(-16 200 215)"/><g fill="#141414" opacity=".12"><circle cx="200" cy="195" r="72"/><path d="M62 500c0-120 70-196 138-196s138 76 138 196z"/></g></svg>';
}

/**
 * Team cards for the Team page. Returns '' when there are no members.
 */
function gb_team_cards() {
	$members = get_posts( array(
		'post_type'      => 'gb_team',
		'posts_per_page' => 48,
		'post_status'    => 'publish',
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
	) );
	if ( ! $members ) {
		return '';
	}
	$out = '';
	foreach ( $members as $m ) {
		$name  = get_the_title( $m );
		$role  = get_post_meta( $m->ID, 'gb_role', true );
		$tz    = get_post_meta( $m->ID, 'gb_tz', true );
		$li    = get_post_meta( $m->ID, 'gb_linkedin', true );
		$ask   = array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $m->ID, 'gb_ask', true ) ) ) ) );
		$bio   = trim( wp_strip_all_tags( $m->post_content ) );
		$photo = get_the_post_thumbnail_url( $m, 'gb-portrait' );
		$pic   = $photo ? '<img src="' . esc_url( $photo ) . '" alt="" width="400" height="500" loading="lazy">' : gb_portrait_svg( 'm' . $m->ID );
		$tags  = '';
		foreach ( array_slice( $ask, 0, 3 ) as $a ) {
			$tags .= '<span>' . esc_html( $a ) . '</span>';
		}
		$out .= sprintf(
			'<button class="tcard%1$s" type="button" aria-label="%2$s" aria-haspopup="dialog" data-name="%3$s" data-role="%4$s" data-tz="%5$s" data-li="%6$s" data-ask="%7$s" data-bio="%8$s" data-photo="%9$s"><span class="tcard__photo">%10$s</span><span class="tcard__light" aria-hidden="true"></span>%11$s%12$s<span class="tcard__strip"><span class="tcard__nm">%13$s</span><span class="tcard__rl">%14$s</span><span class="tcard__more"><span class="tcard__bio">%15$s</span><span class="tcard__tags">%16$s</span></span></span></button>',
			$photo ? '' : ' tcard--ph',
			esc_attr( $name . ( $role ? ', ' . $role : '' ) . '. View profile' ),
			esc_attr( $name ),
			esc_attr( $role ),
			esc_attr( $tz ),
			esc_url( $li ),
			esc_attr( implode( '|', $ask ) ),
			esc_attr( $bio ),
			esc_url( $photo ? $photo : '' ),
			$pic, // phpcs:ignore -- built from escaped parts.
			$tz ? '<span class="tcard__tz">' . esc_html( $tz ) . '</span>' : '',
			$li ? '<span class="tcard__li" aria-hidden="true">in</span>' : '',
			esc_html( $name ),
			esc_html( $role ),
			esc_html( wp_trim_words( $bio, 24 ) ),
			$tags // phpcs:ignore -- escaped above.
		);
	}
	return $out;
}
