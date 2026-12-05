<?php
/**
 * Small markup helpers shared by the templates (DESIGN.md §4). Every helper
 * escapes what it prints. Text passed to gb_h() may wrap one accent phrase in
 * *asterisks*: "Not an *agency.*" renders the phrase in the serif italic.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Escaped heading text with the *accent phrase* turned into <em class="acc">.
 */
function gb_h( $text ) {
	return preg_replace( '/\*([^*]+)\*/', '<em class="acc">$1</em>', esc_html( $text ) );
}

/**
 * Running copy that mentions the time to first sequences (Customizer).
 */
function gb_launch( $text ) {
	return str_replace( '{launch}', gb_mod( 'launch_time' ), $text );
}

function gb_eyebrow( $text, $num = '' ) {
	return '<span class="eyebrow">' . ( $num ? '<b>' . esc_html( $num ) . '</b> · ' : '' ) . esc_html( $text ) . '</span>';
}

/**
 * Section header: eyebrow, heading, lead. Options: tag (h2), center, link
 * (array label, href), aside (extra HTML placed right of the heading), id.
 */
function gb_sec_head( $eyebrow, $heading, $lead = '', $o = array() ) {
	$o    = wp_parse_args( $o, array( 'tag' => 'h2', 'center' => false, 'link' => null, 'aside' => '', 'id' => '', 'num' => '', 'class' => '' ) );
	$tag  = in_array( $o['tag'], array( 'h1', 'h2', 'h3' ), true ) ? $o['tag'] : 'h2';
	$cls  = 'sec-head' . ( $o['center'] ? ' sec-head--center' : '' ) . ( $o['class'] ? ' ' . $o['class'] : '' );
	$out  = '<div class="' . esc_attr( $cls ) . '">';
	$out .= '<div class="sec-head__main">';
	$out .= $eyebrow ? gb_eyebrow( $eyebrow, $o['num'] ) : '';
	$out .= '<' . $tag . ( $o['id'] ? ' id="' . esc_attr( $o['id'] ) . '"' : '' ) . '>' . gb_h( $heading ) . '</' . $tag . '>';
	$out .= $lead ? '<p class="lead">' . esc_html( $lead ) . '</p>' : '';
	$out .= '</div>';
	if ( $o['link'] || $o['aside'] ) {
		$out .= '<div class="sec-head__aside">';
		$out .= $o['link'] ? gb_text_link( $o['link'][0], $o['link'][1] ) : '';
		$out .= $o['aside'];
		$out .= '</div>';
	}
	return $out . '</div>';
}

function gb_text_link( $label, $href, $icon = 'arrow' ) {
	return '<a class="tlink" href="' . esc_url( $href ) . '">' . esc_html( $label ) . ' ' . gb_icon( $icon, 16 ) . '</a>';
}

/**
 * Button. $variant: primary, secondary, yellow. $size: lg, md, sm.
 */
function gb_btn( $label, $href, $variant = 'primary', $size = 'md', $icon = 'arrow', $attrs = '' ) {
	$ext = 0 === strpos( $href, 'http' ) && false === strpos( $href, home_url() );
	if ( $ext && 'arrow' === $icon ) {
		$icon = 'arrow-up-right';
	}
	return '<a class="btn btn--' . esc_attr( $variant ) . ' btn--' . esc_attr( $size ) . '" href="' . esc_url( $href ) . '"' . ( $ext ? ' target="_blank" rel="noopener"' : '' ) . ( $attrs ? ' ' . $attrs : '' ) . '>' . esc_html( $label ) . ( $icon ? ' ' . gb_icon( $icon, 16, 'btn__ic' ) : '' ) . '</a>';
}

/**
 * "Example" / "Illustrative" pill. $ink = yellow version for ink surfaces.
 */
function gb_pill( $label = 'Example', $ink = false ) {
	return '<span class="ex-pill' . ( $ink ? ' ex-pill--ink' : '' ) . '">' . esc_html( $label ) . '</span>';
}

/**
 * Status chip inside mock-ups. $type: warm, replied, sent, ok, risky, wait, teal.
 */
function gb_chip( $text, $type = 'sent', $icon = '' ) {
	return '<span class="st st--' . esc_attr( $type ) . '">' . ( $icon ? gb_icon( $icon, 12 ) : '' ) . esc_html( $text ) . '</span>';
}

/**
 * Product mock-up frame. Returns the opening markup; close with gb_mock_close().
 */
function gb_mock_open( $title, $pill = 'Example', $cls = '', $right = '' ) {
	return '<div class="mock' . ( $cls ? ' ' . esc_attr( $cls ) : '' ) . '"><div class="mock__bar"><span class="mock__dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="mock__title">' . esc_html( $title ) . '</span><span class="mock__right">' . $right . ( $pill ? gb_pill( $pill ) : '' ) . '</span></div><div class="mock__body">';
}

function gb_mock_close() {
	return '</div></div>';
}

/**
 * Wrap a visual in a figure with a screen-reader caption.
 */
function gb_figure( $caption, $inner, $cls = '' ) {
	return '<figure class="fig' . ( $cls ? ' ' . esc_attr( $cls ) : '' ) . '">' . $inner . '<figcaption class="sr-only">' . esc_html( $caption ) . '</figcaption></figure>';
}

function gb_avatar( $initials, $tone = 'y', $size = 32 ) {
	return '<span class="av av--' . esc_attr( $tone ) . '" style="--s:' . (int) $size . 'px" aria-hidden="true">' . esc_html( $initials ) . '</span>';
}

/**
 * Process / timeline (DESIGN.md §4.10). Each step: phase, t (title), b (body),
 * you (client acts), hl (highlighted). Options: class (e.g. timeline--v for
 * always vertical, timeline--sm).
 */
function gb_timeline( $steps, $o = array() ) {
	$o   = wp_parse_args( $o, array( 'class' => '', 'level' => 'h3' ) );
	$out = '<ol class="timeline' . ( $o['class'] ? ' ' . esc_attr( $o['class'] ) : '' ) . '" style="--n:' . count( $steps ) . '">';
	foreach ( array_values( $steps ) as $i => $s ) {
		$s    = wp_parse_args( $s, array( 'phase' => '', 't' => '', 'b' => '', 'you' => false, 'hl' => false ) );
		$out .= '<li class="tl' . ( $s['hl'] ? ' tl--hl' : '' ) . '">';
		$out .= '<span class="tl__phase">' . esc_html( $s['phase'] ? $s['phase'] : 'Step ' . ( $i + 1 ) ) . '</span>';
		$out .= '<span class="tl__marker" aria-hidden="true">' . ( $i + 1 ) . '</span>';
		$out .= '<div class="tl__body"><' . $o['level'] . ' class="h4">' . esc_html( $s['t'] ) . ( $s['you'] ? ' <span class="you">You</span>' : '' ) . '</' . $o['level'] . '>';
		$out .= $s['b'] ? '<p>' . esc_html( $s['b'] ) . '</p>' : '';
		$out .= '</div></li>';
	}
	return $out . '</ol>';
}

/**
 * Check list with circle-check icons.
 */
function gb_checks( $items, $cls = '' ) {
	$out = '<ul class="checks' . ( $cls ? ' ' . esc_attr( $cls ) : '' ) . '">';
	foreach ( $items as $it ) {
		$out .= '<li>' . gb_icon( 'check-circle', 20 ) . '<span>' . esc_html( $it ) . '</span></li>';
	}
	return $out . '</ul>';
}

/**
 * FAQ accordion (DESIGN.md §4.12). Also queues FAQPage JSON-LD.
 */
function gb_faq( $items ) {
	global $gb_faq_ld;
	$gb_faq_ld = is_array( $gb_faq_ld ) ? $gb_faq_ld : array();
	$out       = '<div class="faq">';
	foreach ( $items as $i => $qa ) {
		$gb_faq_ld[] = $qa;
		$out        .= '<details class="faq__item"' . ( 0 === $i ? ' open' : '' ) . '><summary><span class="faq__q">' . esc_html( $qa[0] ) . '</span><span class="faq__ic" aria-hidden="true">' . gb_icon( 'plus', 16 ) . '</span></summary><div class="faq__a"><p>' . esc_html( $qa[1] ) . '</p></div></details>';
	}
	return $out . '</div>';
}

add_action( 'wp_footer', function () {
	global $gb_faq_ld;
	if ( empty( $gb_faq_ld ) ) {
		return;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(),
	);
	foreach ( $gb_faq_ld as $qa ) {
		$data['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $qa[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
} );

/**
 * Yellow closing band (DESIGN.md §4.17). Buttons: array( label, href ).
 */
function gb_cta_band( $heading, $lead, $b1, $b2 ) {
	$lamp = '<svg class="cta__lamp" viewBox="0 0 120 160" aria-hidden="true" focusable="false"><use href="#i-lamp-pair"/></svg>';
	return '<section class="sec cta" id="cta" aria-labelledby="cta-h"><div class="wrap cta__in">' . $lamp . '<h2 id="cta-h">' . gb_h( $heading ) . '</h2><p class="lead">' . esc_html( $lead ) . '</p><div class="btn-row btn-row--center">' . gb_btn( $b1[0], $b1[1], 'primary', 'lg' ) . gb_btn( $b2[0], $b2[1], 'secondary', 'lg' ) . '</div></div></section>';
}

/**
 * Stat row (DESIGN.md §4.9) from Customizer stat numbers. '' when all are empty.
 */
function gb_stats_row( $nums, $cls = '' ) {
	$items = '';
	foreach ( $nums as $n ) {
		$s = gb_stat( $n );
		if ( ! $s ) {
			continue;
		}
		$items .= '<div class="stat"><dt class="stat__v">' . esc_html( $s['v'] ) . '</dt><dd class="stat__l">' . esc_html( $s['l'] ) . '</dd></div>';
	}
	if ( '' === $items ) {
		return '';
	}
	$note = trim( (string) gb_mod( 'stats_note' ) );
	return '<dl class="stats' . ( $cls ? ' ' . esc_attr( $cls ) : '' ) . '">' . $items . '</dl>' . ( $note ? '<p class="stats-note">' . esc_html( $note ) . '</p>' : '' );
}

/**
 * Hidden spam trap. People never see or fill it.
 */
function gb_hp() {
	static $n = 0;
	$n++;
	return '<div class="hp" aria-hidden="true"><label for="gb_hp_' . $n . '">Leave this empty</label><input type="text" id="gb_hp_' . $n . '" name="gb_hp" tabindex="-1" autocomplete="off" value=""></div>';
}

/* ---------- Form fields (DESIGN.md §4.13) ---------- */

function gb_field_label( $id, $label, $optional ) {
	return '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . ( $optional ? ' <span class="opt">(optional)</span>' : '' ) . '</label>';
}

/**
 * Text-like input. Options: type, req, placeholder, autocomplete, help, key, attrs, value.
 */
function gb_input( $id, $label, $o = array() ) {
	$o    = wp_parse_args( $o, array( 'type' => 'text', 'req' => true, 'placeholder' => '', 'autocomplete' => '', 'help' => '', 'attrs' => '', 'cls' => '' ) );
	$help = $o['help'] ? '<p class="help" id="' . esc_attr( $id ) . '-help">' . esc_html( $o['help'] ) . '</p>' : '';
	return '<div class="field' . ( $o['cls'] ? ' ' . esc_attr( $o['cls'] ) : '' ) . '">' . gb_field_label( $id, $label, ! $o['req'] )
		. '<input class="input" type="' . esc_attr( $o['type'] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '"'
		. ( $o['req'] ? ' data-req aria-required="true"' : '' )
		. ( $o['placeholder'] ? ' placeholder="' . esc_attr( $o['placeholder'] ) . '"' : '' )
		. ( $o['autocomplete'] ? ' autocomplete="' . esc_attr( $o['autocomplete'] ) . '"' : '' )
		. ( $o['help'] ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '' )
		. ( $o['attrs'] ? ' ' . $o['attrs'] : '' ) . '>' . $help . '</div>';
}

function gb_textarea( $id, $label, $o = array() ) {
	$o    = wp_parse_args( $o, array( 'req' => true, 'placeholder' => '', 'help' => '' ) );
	$help = $o['help'] ? '<p class="help" id="' . esc_attr( $id ) . '-help">' . esc_html( $o['help'] ) . '</p>' : '';
	return '<div class="field">' . gb_field_label( $id, $label, ! $o['req'] )
		. '<textarea class="input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" rows="5"'
		. ( $o['req'] ? ' data-req aria-required="true"' : '' )
		. ( $o['placeholder'] ? ' placeholder="' . esc_attr( $o['placeholder'] ) . '"' : '' )
		. ( $o['help'] ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '' ) . '></textarea>' . $help . '</div>';
}

/**
 * Native select. $options: list of labels. Options: req, placeholder (first empty option), attrs.
 */
function gb_select( $id, $label, $options, $o = array() ) {
	$o    = wp_parse_args( $o, array( 'req' => true, 'placeholder' => 'Choose…', 'attrs' => '' ) );
	$opts = $o['placeholder'] ? '<option value="">' . esc_html( $o['placeholder'] ) . '</option>' : '';
	foreach ( $options as $op ) {
		$opts .= '<option>' . esc_html( $op ) . '</option>';
	}
	return '<div class="field">' . gb_field_label( $id, $label, ! $o['req'] )
		. '<select class="input" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '"' . ( $o['req'] ? ' data-req aria-required="true"' : '' ) . ( $o['attrs'] ? ' ' . $o['attrs'] : '' ) . '>' . $opts . '</select></div>';
}

/**
 * Chip group (checkbox or radio pills) in a fieldset with a legend.
 */
function gb_chips( $name, $legend, $options, $type = 'checkbox', $o = array() ) {
	$o   = wp_parse_args( $o, array( 'req' => false, 'optional' => false, 'checked' => array(), 'cls' => '' ) );
	$out = '<fieldset class="field' . ( $o['cls'] ? ' ' . esc_attr( $o['cls'] ) : '' ) . '"' . ( $o['req'] ? ' data-req-group' : '' ) . '><legend class="lbl">' . esc_html( $legend ) . ( $o['optional'] ? ' <span class="opt">(optional)</span>' : '' ) . '</legend><div class="chips">';
	foreach ( array_values( $options ) as $i => $op ) {
		$id   = $name . '-' . ( $i + 1 );
		$out .= '<span class="chip-opt"><input type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $op ) . '"' . ( in_array( $op, $o['checked'], true ) ? ' checked' : '' ) . '><label for="' . esc_attr( $id ) . '">' . gb_icon( 'check', 14 ) . esc_html( $op ) . '</label></span>';
	}
	return $out . '</div></fieldset>';
}

/**
 * Consent checkbox. $html is trusted, already-escaped label HTML.
 */
function gb_consent( $id, $key, $html ) {
	return '<div class="field field--check"><span class="check"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="Yes" data-req aria-required="true" data-key="' . esc_attr( $key ) . '"><label for="' . esc_attr( $id ) . '"><span class="check__box" aria-hidden="true">' . gb_icon( 'check', 14 ) . '</span><span>' . $html . '</span></label></span></div>';
}

/**
 * Submit row: error summary, button and a short note.
 */
function gb_submit_row( $label, $note = '' ) {
	return '<div class="submit-row"><p class="err" role="alert" hidden></p><button class="btn btn--primary btn--lg" type="submit"><span class="btn__label">' . esc_html( $label ) . '</span> ' . gb_icon( 'arrow', 16, 'btn__ic' ) . '</button>' . ( $note ? '<p class="submit-note">' . esc_html( $note ) . '</p>' : '' ) . '</div>';
}

/**
 * Success panel shown in place of a form. $next: list of steps (optional).
 */
function gb_done_panel( $id, $chip, $heading_html, $line_html, $next = array(), $button = '' ) {
	$steps = array();
	foreach ( $next as $n ) {
		$steps[] = array( 'phase' => '', 't' => $n, 'b' => '' );
	}
	$list = '';
	if ( $next ) {
		$list = '<div class="done__next"><p class="mono-label">What happens next</p><ol class="next-list">';
		foreach ( $next as $i => $n ) {
			$list .= '<li><span class="next-list__n" aria-hidden="true">' . ( $i + 1 ) . '</span><span>' . esc_html( $n ) . '</span></li>';
		}
		$list .= '</ol></div>';
	}
	return '<div class="card done" id="' . esc_attr( $id ) . '" hidden>' . gb_chip( $chip, 'ok', 'check' ) . '<h3 tabindex="-1">' . $heading_html . '</h3><p class="done__line">' . $line_html . '</p>' . $list . $button . '</div>';
}

/* ---------- Services helpers ---------- */

function gb_fact_chips( $items ) {
	$out = '<ul class="facts" aria-label="Key facts">';
	foreach ( $items as $it ) {
		$out .= '<li>' . esc_html( $it ) . '</li>';
	}
	return $out . '</ul>';
}

/**
 * "How we set it up" numbered list. Items: array( title, line ). $start = first number.
 */
function gb_setup_list( $items, $start = 1 ) {
	$out = '<ol class="setup" start="' . (int) $start . '">';
	foreach ( array_values( $items ) as $i => $it ) {
		$out .= '<li><span class="setup__n" aria-hidden="true">' . sprintf( '%02d', $start + $i ) . '</span><div><h4>' . esc_html( $it[0] ) . '</h4><p>' . esc_html( $it[1] ) . '</p></div></li>';
	}
	return $out . '</ol>';
}

function gb_diff_cards( $items ) {
	$out = '<div class="diff"><h3 class="sr-only">What’s different</h3>';
	foreach ( $items as $it ) {
		$out .= '<div class="card card--sm diff__card">' . gb_icon( 'check-circle', 24 ) . '<h4>' . esc_html( $it[0] ) . '</h4><p>' . esc_html( $it[1] ) . '</p></div>';
	}
	return $out . '</div>';
}

function gb_wedo( $we, $you ) {
	$li = function ( $items ) {
		$o = '';
		foreach ( $items as $it ) {
			$o .= '<li>' . esc_html( $it ) . '</li>';
		}
		return $o;
	};
	return '<div class="wedo"><div class="wedo__we"><p class="mono-label">We do</p><ul>' . $li( $we ) . '</ul></div><div class="wedo__you"><p class="mono-label">You do</p><ul>' . $li( $you ) . '</ul></div></div>';
}
