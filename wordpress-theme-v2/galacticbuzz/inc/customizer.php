<?php
/**
 * Appearance > Customize > Galactic Buzz: contact details, booking link,
 * where form submissions go, stats and client testimonials.
 *
 * Every value has a default (gb_mod_defaults). A default is only used while
 * the setting has never been saved, so values already entered on the live
 * site keep working after an upgrade.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Email list: splits on commas, semicolons, spaces or new lines, keeps each
 * valid address once and drops the rest. Returns an array for wp_mail().
 */
function gb_email_list( $value ) {
	$out = array();
	foreach ( preg_split( '/[\s,;]+/', (string) $value ) as $part ) {
		$part = sanitize_email( $part );
		if ( $part && is_email( $part ) && ! in_array( $part, $out, true ) ) {
			$out[] = $part;
		}
	}
	return $out;
}

function gb_sanitize_email_list( $value ) {
	return implode( ', ', gb_email_list( $value ) );
}

function gb_sanitize_checkbox( $value ) {
	return $value ? 1 : 0;
}

/**
 * v1.0.0 saved "a@site.io, b@site.io" as the single broken address
 * "a@site.ioBsite.io". Turn that back into the two real addresses, once.
 */
add_action( 'init', function () {
	if ( get_option( 'gb_fix_lead_email_101' ) ) {
		return;
	}
	$stored = (string) get_theme_mod( 'gb_lead_email', '' );
	if ( preg_match( '/^([^@,\s]+)@([a-z0-9-]+)\.([a-z]{2,})([a-z0-9._-]+?)\2\.\3$/i', $stored, $m ) ) {
		set_theme_mod( 'gb_lead_email', $m[1] . '@' . $m[2] . '.' . $m[3] . ', ' . $m[4] . '@' . $m[2] . '.' . $m[3] );
	}
	update_option( 'gb_fix_lead_email_101', 1 );
} );

/**
 * Defaults for every Customizer setting (CONTENT.md §11).
 */
function gb_mod_defaults() {
	return array(
		// Contact & booking.
		'contact_email' => 'hello@galacticbuzz.io',
		'lead_email'    => 'amardeep@galacticbuzz.io, amit@galacticbuzz.io',
		'phone'         => '+91 94262 47111',
		'phone2'        => '+91 95588 38108',
		'linkedin'      => 'https://www.linkedin.com/company/galactic-buzz/',
		'booking_url'   => 'https://calendly.com/galacticbuzz/meet',
		'hours'         => 'Mon–Fri, covering US, UK, UAE and Australian business hours',
		'reply_time'    => 'We reply within one working day.',
		'launch_time'   => '48 hours',

		// Stats. Each one is hidden while its value is empty.
		'stat1_value'   => '3×',
		'stat1_label'   => 'Reply rate vs. industry average',
		'stat2_value'   => '48h',
		'stat2_label'   => 'From kickoff to first sequences live',
		'stat3_value'   => '17',
		'stat3_label'   => 'Specialists across channels and industries',
		'stat4_value'   => '60+',
		'stat4_label'   => 'B2B clients across SaaS, services and enterprise',
		'stat5_value'   => '5,000–10,000',
		'stat5_label'   => 'Verified contacts reached per month',
		'stats_note'    => 'Figures provided by Galactic Buzz.',

		// Testimonials. Each one renders only when its quote is filled in.
		't1_quote'      => 'We went from cold outreach anxiety to 8 qualified calls in our first month. The team feels genuinely embedded in our business.',
		't1_short'      => 'The team feels genuinely embedded in our business.',
		't1_name'       => 'Randeep S.',
		't1_role'       => 'NVS Analytics',
		't1_mval'       => '8',
		't1_mlabel'     => 'meetings, month 1',
		't1_featured'   => 0,
		't2_quote'      => 'I stopped worrying about pipeline. Galactic Buzz handles the top of funnel completely — I just show up to the calls they book.',
		't2_short'      => '',
		't2_name'       => 'Ishan S.',
		't2_role'       => 'Prime Techno Works',
		't2_mval'       => '3×',
		't2_mlabel'     => 'pipeline growth',
		't2_featured'   => 0,
		't3_quote'      => 'Other agencies give you activity metrics. Galactic Buzz gives you conversations. That\'s the difference — they care about conversations, not clicks.',
		't3_short'      => 'They care about conversations, not clicks.',
		't3_name'       => 'Colin R.',
		't3_role'       => 'Fractional CRO',
		't3_mval'       => '62%',
		't3_mlabel'     => 'email open rate',
		't3_featured'   => 1,
	);
}

add_action( 'customize_register', function ( $wp ) {
	$wp->add_panel( 'gb', array(
		'title'    => 'Galactic Buzz',
		'priority' => 30,
	) );

	$add = function ( $section, $key, $label, $desc, $type ) use ( $wp ) {
		$sanitize = array(
			'emails'   => 'gb_sanitize_email_list',
			'email'    => 'sanitize_email',
			'url'      => 'esc_url_raw',
			'textarea' => 'sanitize_textarea_field',
			'checkbox' => 'gb_sanitize_checkbox',
		);
		$defaults = gb_mod_defaults();
		$wp->add_setting( 'gb_' . $key, array(
			'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
			'sanitize_callback' => isset( $sanitize[ $type ] ) ? $sanitize[ $type ] : 'sanitize_text_field',
		) );
		$wp->add_control( 'gb_' . $key, array(
			'label'       => $label,
			'description' => $desc,
			'section'     => $section,
			'type'        => 'emails' === $type ? 'textarea' : $type,
		) );
	};

	/* Contact & booking */
	$wp->add_section( 'gb_contact', array( 'title' => 'Contact & booking', 'panel' => 'gb' ) );
	$add( 'gb_contact', 'contact_email', 'Public email address', 'Shown on Get started, in the mobile menu and in the footer of legal pages.', 'email' );
	$add( 'gb_contact', 'lead_email', 'Send form submissions to', 'One or more addresses, separated by commas, semicolons or new lines. Every address gets every submission. Leave empty to use the site admin email. Every submission is also saved under Leads.', 'emails' );
	$add( 'gb_contact', 'phone', 'Phone / WhatsApp 1', 'Leave empty to hide it.', 'text' );
	$add( 'gb_contact', 'phone2', 'Phone / WhatsApp 2', 'Leave empty to hide it.', 'text' );
	$add( 'gb_contact', 'linkedin', 'Company LinkedIn URL', 'Leave empty to hide it.', 'url' );
	$add( 'gb_contact', 'booking_url', 'Calendly or Cal.com link', 'When set, Get started shows your live booking calendar. When empty, visitors request a preferred day and time and you confirm by email.', 'url' );
	$add( 'gb_contact', 'hours', 'Working hours', '', 'text' );
	$add( 'gb_contact', 'reply_time', 'Reply-time promise', 'Shown next to the message form and in the contact details.', 'text' );
	$add( 'gb_contact', 'launch_time', 'Time to first sequences (in running text)', 'Used in sentences such as “First sequences go live within 48 hours of kickoff”. Keep it in step with stat 2.', 'text' );

	/* Stats */
	$wp->add_section( 'gb_stats', array(
		'title'       => 'Stats',
		'panel'       => 'gb',
		'description' => 'Stats 1–4 appear on the homepage (Proof). Stats 3 and 4 also appear on the Team page, stat 5 on Services (Cold email). Empty the value to hide a stat. Only publish figures you can stand behind.',
	) );
	$where = array( 1 => 'Home', 2 => 'Home', 3 => 'Home and Team', 4 => 'Home and Team', 5 => 'Services · Cold email' );
	for ( $i = 1; $i <= 5; $i++ ) {
		$add( 'gb_stats', "stat{$i}_value", "Stat $i: value ({$where[ $i ]})", 'e.g. 3×, 48h, 60+', 'text' );
		$add( 'gb_stats', "stat{$i}_label", "Stat $i: label", '', 'text' );
	}
	$add( 'gb_stats', 'stats_note', 'Footnote under the stats', 'Leave empty to hide it.', 'text' );

	/* Testimonials */
	$wp->add_section( 'gb_testimonials', array(
		'title'       => 'Testimonials',
		'panel'       => 'gb',
		'description' => 'Each testimonial appears once its quote is filled in. The short quote, when filled, also appears as a floating card in the homepage hero. Use real quotes with the client’s permission.',
	) );
	for ( $i = 1; $i <= 3; $i++ ) {
		$add( 'gb_testimonials', "t{$i}_quote", "Testimonial $i: quote", '', 'textarea' );
		$add( 'gb_testimonials', "t{$i}_short", "Testimonial $i: short quote (hero card)", 'One short sentence. Leave empty to keep it out of the hero.', 'text' );
		$add( 'gb_testimonials', "t{$i}_name", "Testimonial $i: name", '', 'text' );
		$add( 'gb_testimonials', "t{$i}_role", "Testimonial $i: company or role", '', 'text' );
		$add( 'gb_testimonials', "t{$i}_mval", "Testimonial $i: metric value (optional)", 'e.g. 8 or 62%', 'text' );
		$add( 'gb_testimonials', "t{$i}_mlabel", "Testimonial $i: metric label (optional)", 'e.g. meetings, month 1', 'text' );
		$add( 'gb_testimonials', "t{$i}_featured", "Feature this quote", 'Shows it as the large full-width quote on the homepage. Tick one.', 'checkbox' );
	}
} );

/**
 * Filled-in stats, keyed by number. Each item: array( 'v' => value, 'l' => label ).
 */
function gb_stat( $n ) {
	$v = trim( (string) gb_mod( "stat{$n}_value" ) );
	if ( '' === $v ) {
		return null;
	}
	return array( 'v' => $v, 'l' => trim( (string) gb_mod( "stat{$n}_label" ) ) );
}

/**
 * Filled-in testimonials, keyed by slot number.
 */
function gb_testimonial_list() {
	$out = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$quote = trim( (string) gb_mod( "t{$i}_quote" ) );
		if ( '' === $quote ) {
			continue;
		}
		$mval   = trim( (string) gb_mod( "t{$i}_mval" ) );
		$mlabel = trim( (string) gb_mod( "t{$i}_mlabel" ) );
		// v1 had one free-text "result chip" field; show it as the label if the new fields are empty.
		$legacy = trim( (string) get_theme_mod( "gb_t{$i}_metric", '' ) );
		if ( '' === $mval && '' === $mlabel && '' !== $legacy ) {
			$mlabel = $legacy;
		}
		$out[ $i ] = array(
			'quote'    => $quote,
			'short'    => trim( (string) gb_mod( "t{$i}_short" ) ),
			'name'     => trim( (string) gb_mod( "t{$i}_name" ) ),
			'role'     => trim( (string) gb_mod( "t{$i}_role" ) ),
			'mval'     => $mval,
			'mlabel'   => $mlabel,
			'featured' => (bool) gb_mod( "t{$i}_featured" ),
		);
	}
	return $out;
}
