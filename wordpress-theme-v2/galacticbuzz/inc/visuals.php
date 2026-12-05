<?php
/**
 * Code-built visuals V1–V16 (DESIGN.md §5). Every mock-up shows client-side
 * work ("Your profile", "yourfirm.com") and carries an "Example" pill; the
 * compounding chart carries "Illustrative". No real names, logos or results.
 * Each function returns HTML.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Shared fragments ---------- */

function gb_pass_chips( $ready = 'Ready' ) {
	return '<span class="chiprow">' . gb_chip( 'SPF', 'ok' ) . gb_chip( 'DKIM', 'ok' ) . gb_chip( 'DMARC', 'ok' ) . ( $ready ? gb_chip( $ready, 'ok', 'check' ) : '' ) . '</span>';
}

function gb_quality_bar( $pill = true ) {
	return '<div class="qbar">' . ( $pill ? '<div class="qbar__top"><span class="mono-label">List quality</span>' . gb_pill( 'Illustrative' ) . '</div>' : '' )
		. '<div class="qbar__bar" aria-hidden="true"><span class="qbar__s qbar__s--1"></span><span class="qbar__s qbar__s--2"></span><span class="qbar__s qbar__s--3"></span></div>'
		. '<ul class="qbar__legend"><li><i class="qk qk--1"></i>Verified, used</li><li><i class="qk qk--2"></i>Invalid or risky, removed</li><li><i class="qk qk--3"></i>Existing clients, suppressed</li></ul></div>';
}

function gb_sparkline() {
	return '<svg class="spark" viewBox="0 0 120 36" aria-hidden="true" focusable="false"><polyline fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" points="4,30 22,27 40,28 58,20 76,21 94,12 114,6"/><circle cx="114" cy="6" r="4.5" fill="#FFD800" stroke="#141414" stroke-width="1.5"/></svg>';
}

/* ---------- V1 · Home hero mosaic ---------- */

function gb_v1_mosaic() {
	$a = '<div class="mt mt--a">' . gb_mock_open( 'Messaging · your profile', 'Example' )
		. '<div class="thread__head">' . gb_avatar( 'MH', 'y', 32 ) . '<div><b>Mark H.</b><small>Managing Partner, CPA firm · Denver</small></div></div>'
		. '<div class="bubbles"><p class="bub bub--out">Hi Mark, saw you’re hiring two staff accountants before tax season. We take month-end close off CPA firms’ plates. Worth a quick chat?</p><p class="bub bub--in">Timing’s good. Thursday?</p></div>'
		. '<div class="thread__foot">' . gb_chip( 'Warm', 'warm' ) . '<span>Handed to you · notes attached</span></div>'
		. gb_mock_close() . '</div>';

	$c = '<div class="mt mt--c"><div class="brief-card brief-card--sm"><div class="brief-card__top"><span class="brief-card__label">Call brief · Tue 10:30 CT</span>' . gb_pill( 'Example', true ) . '</div>'
		. '<dl><div><dt>Who</dt><dd>Operations Director, IT services firm · Austin</dd></div><div><dt>Last touch</dt><dd>Accepted your request · Day 5</dd></div><div><dt>Open with</dt><dd>Their new Dallas office</dd></div></dl></div></div>';

	$b = '<div class="mt mt--b">' . gb_mock_open( 'Email setup', '' )
		. '<div class="dom-row dom-row--main">' . gb_icon( 'lock', 16 ) . '<span class="mono">yourfirm.com</span>' . gb_chip( 'Protected · no cold email', 'teal' ) . '</div>'
		. '<div class="dom-row"><span class="mono">tryyourfirm.com</span>' . gb_pass_chips() . '</div>'
		. '<div class="dom-row"><span class="mono">yourfirm-team.com</span>' . gb_pass_chips() . '</div>'
		. gb_mock_close() . '</div>';

	$d = '<div class="mt mt--d">' . gb_mock_open( 'This week', '' )
		. '<div class="kpis kpis--mini"><div><small>Conversations</small><b>31</b></div><div><small>Warm leads</small><b>6</b></div><div><small>Meetings</small><b>4</b></div></div>'
		. gb_sparkline() . gb_mock_close() . '</div>';

	$e = '<div class="mt mt--e"><div class="card prof-mini">' . gb_chip( 'After', 'warm' ) . '<b>Your name</b><p>Month-end close for US CPA firms, done by day 5</p></div></div>';

	$inner = '<div class="mosaic" tabindex="0" role="region" aria-label="Example workflow views">' . $a . $c . $b . $d . $e . '</div>';
	return '<figure class="fig mosaic-fig">' . $inner . '<figcaption class="mosaic-cap">Example views from a client workspace.</figcaption></figure>';
}

/**
 * Floating quote cards for the hero (only testimonials with a short quote).
 */
function gb_hero_quotes() {
	$out = '';
	$n   = 0;
	foreach ( gb_testimonial_list() as $t ) {
		if ( '' === $t['short'] || $n >= 2 ) {
			continue;
		}
		$n++;
		$out .= '<figure class="fq fq--' . ( 1 === $n ? 'a' : 'b' ) . '" tabindex="0"><blockquote>“' . esc_html( $t['short'] ) . '”</blockquote><figcaption><b>' . esc_html( $t['name'] ) . '</b>' . ( $t['role'] ? ' <span>' . esc_html( $t['role'] ) . '</span>' : '' ) . '</figcaption></figure>';
	}
	return $out ? '<div class="hero__quotes">' . $out . '</div>' : '';
}

/* ---------- V2 · The CSV vs the conversation ---------- */

function gb_v2_problem() {
	$rows = '';
	for ( $i = 0; $i < 6; $i++ ) {
		$w     = array( array( 70, 82, 64, 90 ), array( 58, 74, 80, 76 ), array( 80, 60, 70, 88 ), array( 64, 88, 56, 72 ), array( 74, 66, 84, 80 ), array( 60, 78, 68, 92 ) );
		$rows .= '<tr>';
		foreach ( $w[ $i ] as $pct ) {
			$rows .= '<td><i class="blur" style="width:' . (int) $pct . '%"></i></td>';
		}
		$rows .= '</tr>';
	}
	$left = '<div class="v2__col"><span class="vtag">What most agencies hand over</span><div class="mock mock--csv"><div class="mock__bar"><span class="mock__dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="mock__title">leads_final_v3.csv</span></div><div class="mock__body"><table class="csv" aria-hidden="true"><thead><tr><th>Name</th><th>Title</th><th>Company</th><th>Email</th></tr></thead><tbody>' . $rows . '</tbody></table><p class="csv__foot">2,000 rows · no context · no follow-up</p></div></div></div>';

	$right = '<div class="v2__col"><span class="vtag vtag--on">What we hand over</span>' . gb_mock_open( 'Your inbox', 'Example', 'mock--alive' )
		. '<div class="convo">' . gb_avatar( 'MH', 'y', 36 ) . '<div><b>Mark H. replied</b><p>“Thursday works. Send the invite.”</p></div>' . gb_chip( 'Booked', 'ok' ) . '</div>'
		. '<div class="handover"><p class="mono-label">Handover note</p><dl><div><dt>Why now</dt><dd>Hiring two staff accountants</dd></div><div><dt>Asked about</dt><dd>Month-end close in tax season</dd></div><div><dt>Booked</dt><dd>Thu 11:00 MT on your calendar</dd></div></dl></div>'
		. gb_mock_close() . '</div>';

	return gb_figure( 'Example comparison: a spreadsheet of 2,000 unnamed rows from a typical agency, next to a replied conversation with a handover note and a booked meeting.', '<div class="v2">' . $left . $right . '</div>' );
}

/* ---------- V3 · Who sees what ---------- */

function gb_v3_who() {
	$team = array( array( 'search', 'Researchers' ), array( 'pen', 'Writers' ), array( 'headset', 'Callers' ), array( 'user', 'Client lead' ) );
	$see  = array( array( 'linkedin', 'Your LinkedIn profile' ), array( 'mail', 'Email from your brand’s domains' ), array( 'phone', 'Calls on behalf of your firm' ), array( 'cal', 'Meetings on your calendar' ) );
	$l    = '';
	foreach ( $team as $t ) {
		$l .= '<li>' . gb_icon( $t[0], 18 ) . esc_html( $t[1] ) . '</li>';
	}
	$r = '';
	foreach ( $see as $s ) {
		$r .= '<li><span class="ichip">' . gb_icon( $s[0], 18 ) . '</span>' . esc_html( $s[1] ) . '</li>';
	}
	$html = '<div class="v3"><div class="card v3__team"><p class="mono-label">Behind the scenes · Our team</p><ul class="v3__chips">' . $l . '</ul></div>'
		. '<div class="v3__link" aria-hidden="true"><span class="mono">works through</span><i></i></div>'
		. '<div class="card v3__you"><p class="mono-label">What prospects see · Your name</p><ul class="v3__rows">' . $r . '</ul></div></div>';
	return gb_figure( 'Diagram: our researchers, writers, callers and client lead work behind the scenes; prospects only see your LinkedIn profile, email from your brand’s domains, calls on behalf of your firm and meetings on your calendar.', $html );
}

/* ---------- V4 · Channel orchestration ---------- */

function gb_v4_steps() {
	return array(
		array( 1, 'LinkedIn', 'linkedin', 0, 'A profile visit and a personal connection request, from your profile.' ),
		array( 3, 'Email', 'mail', 1, 'A short first email from a warmed domain in your brand. One idea, no attachments.' ),
		array( 5, 'LinkedIn', 'linkedin', 0, 'Request accepted. A note that picks up where the email left off.' ),
		array( 8, 'Phone', 'phone', 2, 'A researched call. The caller knows the firm, the role and the last touch.' ),
		array( 10, 'Email', 'mail', 1, 'A short follow-up with one relevant example.' ),
		array( 12, 'Your calendar', 'cal', 3, '“Thursday works.” The meeting is booked and you get a brief.' ),
	);
}

function gb_v4_orchestration() {
	$steps = gb_v4_steps();
	$lanes = array( array( 'linkedin', 'LinkedIn' ), array( 'mail', 'Email' ), array( 'phone', 'Phone' ), array( 'cal', 'Your calendar' ) );
	$x     = function ( $day ) {
		return round( ( $day - 0.5 ) / 12 * 1000, 1 );
	};
	$y     = function ( $lane ) {
		return round( ( $lane + 0.5 ) / 4 * 256, 1 );
	};

	// Path: horizontal, then vertical between lanes, then horizontal (metro-line style).
	$pts = array();
	foreach ( $steps as $i => $s ) {
		$px = $x( $s[0] );
		$py = $y( $s[3] );
		if ( $i > 0 ) {
			$prev  = $pts[ count( $pts ) - 1 ];
			$mid   = round( ( $prev[0] + $px ) / 2, 1 );
			$pts[] = array( $mid, $prev[1] );
			$pts[] = array( $mid, $py );
		}
		$pts[] = array( $px, $py, $i );
	}
	$seg_solid_a = array();
	$seg_dash    = array();
	$seg_solid_b = array();
	$phase       = 0; // 0 before node 4, 1 between 4 and 5, 2 after 5.
	foreach ( $pts as $p ) {
		if ( 0 === $phase ) {
			$seg_solid_a[] = $p;
			if ( isset( $p[2] ) && 3 === $p[2] ) {
				$phase      = 1;
				$seg_dash[] = $p;
			}
		} elseif ( 1 === $phase ) {
			$seg_dash[] = $p;
			if ( isset( $p[2] ) && 4 === $p[2] ) {
				$phase         = 2;
				$seg_solid_b[] = $p;
			}
		} else {
			$seg_solid_b[] = $p;
		}
	}
	$poly = function ( $arr ) {
		return implode( ' ', array_map( function ( $p ) {
			return $p[0] . ',' . $p[1];
		}, $arr ) );
	};
	$route = array();
	foreach ( $pts as $p ) {
		$route[] = array( round( $p[0] / 10, 2 ), round( $p[1] / 2.56, 2 ), isset( $p[2] ) ? $p[2] : -1 );
	}

	$lane_html = '';
	foreach ( $lanes as $l ) {
		$lane_html .= '<div class="orch__lane"><span class="orch__lab">' . gb_icon( $l[0], 20 ) . esc_html( $l[1] ) . '</span><span class="orch__track"></span></div>';
	}
	$days = '';
	for ( $d = 1; $d <= 12; $d++ ) {
		$days .= '<span>' . $d . '</span>';
	}
	$nodes = '';
	foreach ( $steps as $i => $s ) {
		$last   = 5 === $i;
		$nodes .= '<span class="orch__node' . ( $last ? ' orch__node--end' : '' ) . '" data-n="' . $i . '" style="left:' . ( $x( $s[0] ) / 10 ) . '%;top:' . ( $y( $s[3] ) / 2.56 ) . '%">' . ( $last ? gb_icon( 'check', 18 ) : ( $i + 1 ) ) . '</span>';
	}
	$svg = '<svg class="orch__svg" viewBox="0 0 1000 256" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
		. '<polyline points="' . esc_attr( $poly( $seg_solid_a ) ) . '"/><polyline class="dash" points="' . esc_attr( $poly( $seg_dash ) ) . '"/><polyline points="' . esc_attr( $poly( $seg_solid_b ) ) . '"/></svg>';

	$list = '<ol class="orch__list">';
	foreach ( $steps as $i => $s ) {
		$list .= '<li data-n="' . $i . '"><span class="orch__num" aria-hidden="true">' . ( $i + 1 ) . '</span><div><p class="orch__day"><span class="ichip ichip--sm">' . gb_icon( $s[2], 16 ) . '</span>Day ' . $s[0] . ' · ' . esc_html( $s[1] ) . '</p><p>' . esc_html( $s[4] ) . '</p></div></li>';
	}
	$list .= '</ol>';

	$diagram = '<div class="orch__diagram" aria-hidden="true"><div class="orch__days"><span class="orch__lab orch__lab--blank"></span><div>' . $days . '</div></div><div class="orch__body"><div class="orch__lanes">' . $lane_html . '</div><div class="orch__plot">' . $svg . $nodes . '<span class="orch__dot" hidden></span></div></div></div>';

	$html = '<div class="card orch" id="orch" data-route="' . esc_attr( wp_json_encode( $route ) ) . '"><div class="orch__head"><h3 class="h4">One prospect, 12 days</h3>' . gb_pill() . '</div>' . $diagram . $list . '</div>';
	return '<figure class="fig">' . $html . '<figcaption class="orch__cap">Example sequence. We set the real cadence per client, per market and per buyer.</figcaption></figure>';
}

/* ---------- V5 · LinkedIn conversation (Services) ---------- */

function gb_v5_linkedin() {
	$inbox = array(
		array( 'MH', 'Mark H.', 'Managing Partner, CPA firm', 'Timing’s good. Thursday?', 'Warm', 'warm', 'y', true ),
		array( 'JR', 'Jess R.', 'Head of Finance, SaaS', 'Can you send a case study?', 'Replied', 'replied', 't', false ),
		array( 'DK', 'Dev K.', 'CTO, logistics', 'Accepted your request', 'Connected', 'sent', 's', false ),
		array( 'AL', 'Amy L.', 'Founder, design studio', 'Request sent · personal note', 'Sent', 'sent', 's', false ),
	);
	$list = '';
	foreach ( $inbox as $i => $r ) {
		$list .= '<li class="' . ( $r[7] ? 'on' : '' ) . ( $i > 1 ? ' li--more' : '' ) . '">' . gb_avatar( $r[0], $r[6], 30 ) . '<div><b>' . esc_html( $r[1] ) . '</b><small>' . esc_html( $r[2] ) . '</small><span class="last">' . esc_html( $r[3] ) . '</span></div>' . gb_chip( $r[4], $r[5] ) . '</li>';
	}
	$thread = '<div class="lt__thread"><div class="thread__head">' . gb_avatar( 'MH', 'y', 32 ) . '<div><b>Mark H.</b><small>Managing Partner, CPA firm · Denver</small></div></div>'
		. '<div class="bubbles"><p class="bub bub--out"><span class="bub__tag">Connection note</span>Mark, enjoyed your post on staffing before tax season. Connecting with other Colorado firm owners.</p>'
		. '<p class="bub bub--out">Thanks for connecting. Out of interest, how are you covering month-end close while you hire?</p>'
		. '<p class="bub bub--in">Stretched, honestly. Two open roles.</p>'
		. '<p class="bub bub--out">We take month-end close off CPA firms’ plates, under your review. Worth 20 minutes Thursday?</p>'
		. '<p class="bub bub--in">Timing’s good. Thursday?</p></div></div>';
	$foot = '<div class="lt__foot"><div class="lt__foot-row">' . gb_chip( 'Warm', 'warm' ) . '<b>Handover ready · brief sent to you</b></div><p class="mono-small">Researched by: Research · Written by: Writer · Approved messaging v2</p></div>';
	$html = gb_mock_open( 'Messaging · your profile', 'Example', 'lt' ) . '<div class="lt__panes"><ul class="lt__inbox">' . $list . '</ul>' . $thread . '</div>' . $foot . gb_mock_close();
	return gb_figure( 'Example LinkedIn inbox on your profile: four prospects at different stages and a five-message thread with a Managing Partner of a CPA firm that ends with a meeting request.', $html );
}

/* ---------- V6 · Email setup panel (Services) ---------- */

function gb_v6_domains() {
	$doms = array(
		array( 'tryyourfirm.com', 100, 'Ready', 'Healthy' ),
		array( 'yourfirm-team.com', 100, 'Ready', 'Healthy' ),
		array( 'getyourfirm.com', 60, 'Warming', '' ),
	);
	$rows = '';
	foreach ( $doms as $d ) {
		$rows .= '<tr><th scope="row" class="mono">' . esc_html( $d[0] ) . '</th><td data-l="Mailboxes" class="mono">3</td><td data-l="Authentication"><span class="chiprow">' . gb_chip( 'SPF', 'ok' ) . gb_chip( 'DKIM', 'ok' ) . gb_chip( 'DMARC', 'ok' ) . '</span></td>'
			. '<td data-l="Warm-up"><span class="warm"><span class="warm__bar"><i style="width:' . (int) $d[1] . '%"></i></span><span class="mono">' . esc_html( $d[2] ) . '</span></span></td>'
			. '<td data-l="Health">' . ( $d[3] ? gb_chip( $d[3], 'ok' ) : '<span class="muted">—</span>' ) . '</td></tr>';
	}
	$html = gb_mock_open( 'Email setup · yourfirm', 'Example', 'dom' )
		. '<div class="dom-row dom-row--main">' . gb_icon( 'lock', 18 ) . '<span class="mono">yourfirm.com</span>' . gb_chip( 'Protected · never sends cold email', 'teal' ) . '</div>'
		. '<p class="mono-label dom__h">Sending domains</p><table class="dom__table"><thead><tr><th scope="col">Domain</th><th scope="col">Mailboxes</th><th scope="col">Authentication</th><th scope="col">Warm-up</th><th scope="col">Health</th></tr></thead><tbody>' . $rows . '</tbody></table>'
		. '<p class="mono-label dom__h">Today’s checks</p><div class="dom__checks"><div><small>Contacts this month</small><b class="mono">7,420 verified</b></div><div><small>Bounce rate</small>' . gb_chip( 'Within limit', 'ok' ) . '</div><div><small>Blacklists</small>' . gb_chip( 'Clear', 'ok' ) . '</div><div><small>Daily cap per mailbox</small>' . gb_chip( 'Set', 'ok' ) . '</div></div>'
		. gb_mock_close();
	return gb_figure( 'Example email setup: your main domain is protected and never sends cold email; three separate sending domains with three mailboxes each, authentication passed, two warmed up and one warming; today’s deliverability checks all clear.', $html );
}

/* ---------- V7 · Cold email pipeline ---------- */

function gb_v7_pipeline() {
	$st = array(
		array( 'target', 'Source', 'Prospects that match your wins', false ),
		array( 'filter', 'Verify', 'Bad and risky addresses removed', false ),
		array( 'search', 'Research', 'A real reason to write', false ),
		array( 'pen', 'Write', 'Short, plain, in your voice', false ),
		array( 'check-circle', 'Approve', 'Nothing sends without your yes', true ),
		array( 'send', 'Send', 'Warmed domains, daily caps', false ),
		array( 'pulse', 'Monitor', 'Deliverability checked daily', false ),
		array( 'user-check', 'Hand over', 'Warm replies, booked and briefed', true ),
	);
	$out = '<ol class="pipe">';
	foreach ( $st as $s ) {
		$out .= '<li class="pipe__st' . ( $s[3] ? ' pipe__st--you' : '' ) . '"><span class="ichip">' . gb_icon( $s[0], 20 ) . '</span><div><b>' . esc_html( $s[1] ) . ( $s[3] ? ' <span class="you">You</span>' : '' ) . '</b><small>' . esc_html( $s[2] ) . '</small></div></li>';
	}
	$out .= '</ol>';
	return gb_figure( 'Diagram of the cold email pipeline in eight stages: source, verify, research, write, approve (you), send, monitor, hand over (you).', '<div class="card pipe-card">' . $out . '<div class="pipe-card__q">' . gb_quality_bar() . '</div></div>' );
}

/* ---------- V8 · Call brief + call log ---------- */

function gb_v8_call() {
	$brief = '<div class="brief-card"><div class="brief-card__top"><span class="brief-card__label">Call brief</span>' . gb_pill( 'Example', true ) . '</div><dl>'
		. '<div><dt>Prospect</dt><dd>Managing Partner, CPA firm · Austin, TX</dd></div>'
		. '<div><dt>Last touches</dt><dd>LinkedIn request accepted (Day 5) · Email sent (Day 3), no reply</dd></div>'
		. '<div><dt>Why now</dt><dd>Hiring two staff accountants</dd></div>'
		. '<div><dt>Open with</dt><dd>Their hiring post. Ask how they cover month-end in tax season.</dd></div>'
		. '<div><dt>If they say “We already outsource”</dt><dd>Ask what they’d change about it.</dd></div>'
		. '<div><dt>Goal</dt><dd>20-minute call with you this week.</dd></div></dl></div>';
	$log   = gb_mock_open( 'Call log · Tuesday', 'Example', 'calllog' )
		. '<ul class="calllog__rows">'
		. '<li>' . gb_icon( 'phone', 16 ) . '<span>Managing Partner · Austin</span>' . gb_chip( 'Booked · Wed 2pm CT', 'ok' ) . '</li>'
		. '<li>' . gb_icon( 'phone', 16 ) . '<span>Ops Director · Tampa</span>' . gb_chip( 'Call back Friday', 'replied' ) . '</li>'
		. '<li>' . gb_icon( 'phone', 16 ) . '<span>CFO · Phoenix</span>' . gb_chip( 'Voicemail · LinkedIn touch sent', 'sent' ) . '</li>'
		. '</ul>' . gb_mock_close();
	return gb_figure( 'Example call brief for a Managing Partner of a CPA firm in Austin, with the last touches, why now, how to open and the goal, next to a call log of three calls.', '<div class="v8">' . $brief . $log . '</div>' );
}

/* ---------- V9 · Profile before / after ---------- */

function gb_v9_profile() {
	$before = '<div class="prof prof--before"><div class="prof__banner"></div><div class="prof__body">' . gb_avatar( 'YN', 's', 64 ) . gb_chip( 'Before', 'sent' ) . '<b>Your name</b><p>Director at Your Firm</p><small>No posts in 8 months · Default banner · No Featured section</small></div></div>';
	$after  = '<div class="prof prof--after"><div class="prof__banner"><span>Month-end close · US CPA firms</span></div><div class="prof__body">' . gb_avatar( 'YN', 'y', 64 ) . gb_chip( 'After', 'warm' ) . '<b>Your name</b><p>Month-end close for US CPA firms, done by day 5</p><small>2 posts a week · Case study in Featured · Banner with proof</small></div></div>';
	return gb_figure( 'Example LinkedIn profile before and after: a vague “Director at Your Firm” headline with no posts, then a clear headline for US CPA firms with regular posts, a case study and a banner with proof.', '<div class="v9"><div class="v9__pill">' . gb_pill() . '</div>' . $before . $after . '</div>' );
}

/* ---------- V10 · CRM pipeline board ---------- */

function gb_v10_crm() {
	$cols = array(
		'New'            => array( array( 'RT', 'Head of Ops, PropTech', 'Fit A', array( 'mail' ) ), array( 'SN', 'Partner, CPA firm', 'Fit B', array( 'linkedin' ) ) ),
		'Engaged'        => array( array( 'JR', 'Head of Finance, SaaS', 'Fit A', array( 'linkedin', 'mail' ) ) ),
		'Warm'           => array( array( 'MH', 'Managing Partner, CPA firm', 'Fit A', array( 'linkedin', 'mail' ) ), array( 'DK', 'CTO, logistics', 'Fit B', array( 'phone' ) ) ),
		'Meeting booked' => array( array( 'AP', 'Ops Director, IT services', 'Fit A', array( 'linkedin', 'phone' ) ) ),
		'Won'            => array( array( 'LC', 'Founder, design studio', 'Fit A', array( 'linkedin' ) ) ),
	);
	$board = '<div class="crm__board" tabindex="0" role="region" aria-label="Example pipeline board">';
	foreach ( $cols as $name => $cards ) {
		$board .= '<div class="crm__col"><p class="crm__h"><span>' . esc_html( $name ) . '</span><span class="crm__n">' . count( $cards ) . '</span></p>';
		foreach ( $cards as $c ) {
			$ic = '';
			foreach ( $c[3] as $i ) {
				$ic .= gb_icon( $i, 14 );
			}
			$board .= '<div class="crm__card">' . gb_avatar( $c[0], 'Fit A' === $c[2] ? 'y' : 't', 26 ) . '<span class="crm__role">' . esc_html( $c[1] ) . '</span><span class="crm__meta"><span class="fit">' . esc_html( $c[2] ) . '</span><span class="crm__src">' . $ic . '</span></span></div>';
		}
		$board .= '</div>';
	}
	$board .= '</div>';
	$rules = '<ul class="crm__rules"><li><span class="rule">Replied ' . gb_icon( 'arrow', 14 ) . ' task for the writer, same day</span></li><li><span class="rule">Meeting booked ' . gb_icon( 'arrow', 14 ) . ' brief sent to you</span></li><li><span class="rule">No-show ' . gb_icon( 'arrow', 14 ) . ' follow-up scheduled</span></li><li class="crm__note">' . gb_icon( 'lock', 14 ) . 'LinkedIn messages: always written by a person.</li></ul>';
	$html  = gb_mock_open( 'Your CRM · pipeline', 'Example', 'crm' ) . $board . $rules . gb_mock_close();
	return gb_figure( 'Example CRM pipeline with five stages from New to Won, and three trigger rules: a reply creates a task for the writer, a booked meeting sends you a brief, a no-show schedules a follow-up. LinkedIn messages are always written by a person.', $html );
}

/* ---------- V11 · Weekly report ---------- */

function gb_v11_report( $live = false ) {
	$kpis = '<div class="kpis"><div><small>Conversations started</small><b>31</b><span>+5 vs last week</span></div><div><small>Warm leads handed over</small><b>6</b><span>+2 vs last week</span></div><div><small>Meetings booked</small><b>4</b><span>+1 vs last week</span></div></div>';
	$rows = array(
		array( 'MP', 'Managing Partner, CPA firm', 'mail', 'Thursday works.', 'Booked', 'ok', 'y' ),
		array( 'HD', 'Head of Data, fintech', 'linkedin', 'Send me the migration example.', 'Replied', 'replied', 't' ),
		array( 'FS', 'Founder, SaaS', 'mail', 'Not this quarter. Try me in March.', 'Not now · follow-up set', 'sent', 's' ),
		array( 'CT', 'CTO, IT services', 'phone', 'Who else have you done this for?', 'Warm', 'warm', 'y' ),
	);
	$feed = '<ul class="feed"' . ( $live ? ' id="feed" aria-live="off"' : '' ) . '>';
	foreach ( $rows as $r ) {
		$feed .= '<li>' . gb_avatar( $r[0], $r[6], 30 ) . '<div class="feed__txt"><b>' . esc_html( $r[1] ) . '</b><span>' . gb_icon( $r[2], 14 ) . '“' . esc_html( $r[3] ) . '”</span></div>' . gb_chip( $r[4], $r[5] ) . '</li>';
	}
	$feed .= '</ul>';
	$right = '<span class="live"><i></i>Updated Monday</span>';
	$html  = gb_mock_open( 'Weekly report · Week 6', 'Example', 'report' )
		. '<div class="report__grid"><div class="report__side">' . $kpis
		. '<div class="report__next"><p class="mono-label">What we’re changing next</p><ul><li>Testing a tax-season angle for UK practices.</li><li>Adding calls for people who accepted but haven’t replied.</li></ul></div></div>'
		. '<div class="report__feed"><p class="mono-label">Conversations this week</p>' . $feed . '</div></div>'
		. '<p class="report__foot">Sent every week · Same data in your CRM</p>'
		. gb_mock_close();
	$html  = str_replace( '<span class="mock__right">', '<span class="mock__right">' . $right, $html );
	return gb_figure( 'Example weekly report: 31 conversations started, 6 warm leads handed over and 4 meetings booked, a list of this week’s conversations with their status, and what changes next.', $html );
}

/* ---------- V12 · Compounding chart ---------- */

function gb_v12_chart( $small = false ) {
	// Network and conversations: share of the plot height at each month centre.
	$area = array( 0.10, 0.19, 0.32, 0.48, 0.68, 0.92 );
	$bars = array( 0, 0.09, 0.2, 0.33, 0.47, 0.62 );
	$p    = array( array( 0, 100 - 0.06 * 100 ) );
	foreach ( $area as $i => $v ) {
		$p[] = array( 50 + 100 * $i, round( 100 - $v * 100, 2 ) );
	}
	$p[] = array( 600, round( 100 - 1.0 * 100, 2 ) );
	// Smooth curve (Catmull-Rom to Bezier).
	$d   = 'M' . $p[0][0] . ',' . $p[0][1];
	$cnt = count( $p );
	for ( $i = 0; $i < $cnt - 1; $i++ ) {
		$p0  = $p[ max( 0, $i - 1 ) ];
		$p1  = $p[ $i ];
		$p2  = $p[ $i + 1 ];
		$p3  = $p[ min( $cnt - 1, $i + 2 ) ];
		$c1x = round( $p1[0] + ( $p2[0] - $p0[0] ) / 6, 2 );
		$c1y = round( $p1[1] + ( $p2[1] - $p0[1] ) / 6, 2 );
		$c2x = round( $p2[0] - ( $p3[0] - $p1[0] ) / 6, 2 );
		$c2y = round( $p2[1] - ( $p3[1] - $p1[1] ) / 6, 2 );
		$d  .= " C$c1x,$c1y $c2x,$c2y {$p2[0]},{$p2[1]}";
	}
	$fill = $d . ' L600,100 L0,100 Z';

	$cols = '';
	foreach ( $bars as $i => $b ) {
		$cols .= '<div class="chart__col" data-m="' . ( $i + 1 ) . '"><span class="chart__bar" style="height:' . ( $b * 100 ) . '%"></span><span class="chart__dim"></span></div>';
	}
	$axis = '';
	for ( $m = 1; $m <= 6; $m++ ) {
		$axis .= '<span data-s="M' . $m . '">Month ' . $m . '</span>';
	}
	$html = '<div class="card chart' . ( $small ? ' chart--sm' : '' ) . '" id="' . ( $small ? 'chartSm' : 'chart' ) . '">'
		. '<div class="chart__top"><ul class="chart__legend"><li><i class="lg lg--area"></i>Network and conversations</li><li><i class="lg lg--bar"></i>Meetings</li></ul>' . gb_pill( 'Illustrative' ) . '</div>'
		. '<div class="chart__plot" aria-hidden="true"><span class="chart__grid" style="top:25%"></span><span class="chart__grid" style="top:50%"></span><span class="chart__grid" style="top:75%"></span>'
		. '<svg class="chart__svg" viewBox="0 0 600 100" preserveAspectRatio="none" focusable="false"><path class="chart__area" d="' . esc_attr( $fill ) . '"/><path class="chart__line" d="' . esc_attr( $d ) . '"/></svg>'
		. '<div class="chart__cols">' . $cols . '</div></div>'
		. '<div class="chart__axis" aria-hidden="true">' . $axis . '</div>'
		. '<div class="chart__phases" aria-hidden="true"><span class="ph ph--1">Warm-up</span><span class="ph ph--2">First meetings</span><span class="ph ph--3">Compounding</span></div>'
		. '</div>';
	return gb_figure( 'Illustrative chart: network and conversations grow on an accelerating curve over six months; meetings start in month two and grow each month after. Month 1 is warm-up, month 2 first meetings, months 3 to 6 compounding.', $html );
}

/* ---------- V13 · Approval queue ---------- */

function gb_v13_approvals( $rows = 3 ) {
	$items = array(
		array( 'linkedin', 'LinkedIn · Connection note', 'v2' ),
		array( 'mail', 'Email · Tax-season sequence (3 steps)', 'v1' ),
		array( 'phone', 'Calls · Talk track update', 'v3' ),
	);
	$out = '';
	foreach ( array_slice( $items, 0, $rows ) as $it ) {
		$out .= '<li><span class="ichip ichip--sm">' . gb_icon( $it[0], 16 ) . '</span><span class="aq__t">' . esc_html( $it[1] ) . ' <span class="mono">' . esc_html( $it[2] ) . '</span></span><span class="aq__btns" aria-hidden="true"><span class="mini-btn mini-btn--ink" tabindex="-1">Approve</span><span class="mini-btn" tabindex="-1">Comment</span></span></li>';
	}
	return '<ul class="aq">' . $out . '</ul>';
}

function gb_v13_frame() {
	$html = gb_mock_open( 'Waiting for your approval', 'Example', 'aq-frame' ) . gb_v13_approvals() . '<p class="aq__foot">' . gb_icon( 'lock', 14 ) . 'Nothing sends until you approve.</p>' . gb_mock_close();
	return gb_figure( 'Example approval queue with three items waiting for your approval: a LinkedIn connection note, a three-step email sequence and a call talk track. Nothing sends until you approve.', $html );
}

/* ---------- V15 · Market clocks ---------- */

function gb_v15_clocks() {
	$m   = array(
		array( 'United States', 'New York', 'America/New_York' ),
		array( 'United Kingdom', 'London', 'Europe/London' ),
		array( 'United Arab Emirates', 'Dubai', 'Asia/Dubai' ),
		array( 'Australia', 'Sydney', 'Australia/Sydney' ),
	);
	$out = '<div class="clocks">';
	foreach ( $m as $c ) {
		$time = 'Local time';
		$open = null;
		try {
			$dt   = new DateTime( 'now', new DateTimeZone( $c[2] ) );
			$time = $dt->format( 'H:i' );
			$h    = (int) $dt->format( 'G' );
			$dow  = (int) $dt->format( 'N' );
			$open = $dow <= 5 && $h >= 9 && $h < 18;
		} catch ( Exception $e ) {
			$open = null;
		}
		$chip = null === $open ? '' : ( $open ? gb_chip( 'Business hours', 'ok' ) : gb_chip( 'After hours', 'sent' ) );
		$out .= '<div class="card clock" data-tz="' . esc_attr( $c[2] ) . '"><h3 class="h4">' . esc_html( $c[0] ) . '</h3><p class="clock__city">' . esc_html( $c[1] ) . '</p><p class="clock__t" aria-live="off">' . esc_html( $time ) . '</p><p class="clock__st">' . $chip . '</p></div>';
	}
	return $out . '</div>';
}

/* ---------- V16 · Find a partner shortlist ---------- */

function gb_v16_shortlist() {
	$firms = array(
		array( 'A', 'Firm A', 'India · 85 staff · 9 yrs', array( 'QBO', '4h overlap' ), 92, 'y' ),
		array( 'B', 'Firm B', 'Philippines · 40 staff · 6 yrs', array( 'QBO', 'US hours' ), 88, 't' ),
		array( 'C', 'Firm C', 'India · 120 staff · 12 yrs', array( 'QBO', 'CPA review' ), 85, 's' ),
	);
	$rows = '';
	foreach ( $firms as $f ) {
		$tags = '';
		foreach ( $f[3] as $t ) {
			$tags .= '<span>' . esc_html( $t ) . '</span>';
		}
		$rows .= '<li class="sl__row">' . gb_avatar( $f[0], $f[5], 36 ) . '<div class="sl__main"><p class="sl__name"><b>' . esc_html( $f[1] ) . '</b>' . gb_chip( 'Checked', 'teal', 'shield' ) . '</p><p class="sl__meta">' . esc_html( $f[2] ) . '</p><p class="sl__tags">' . $tags . '</p></div>'
			. '<span class="ring" style="--p:' . (int) $f[4] . '"><svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><circle cx="20" cy="20" r="17"/><circle class="ring__v" cx="20" cy="20" r="17" pathLength="100"/></svg><b>' . (int) $f[4] . '</b></span></li>';
	}
	$html = gb_mock_open( 'Your shortlist', 'Example', 'sl' ) . '<div class="sl__req"><b>Bookkeeping · QuickBooks Online</b><small>Dental group · Florida, USA</small></div><ul class="sl__list">' . $rows . '</ul>' . gb_mock_close();
	return gb_figure( 'Example shortlist for a bookkeeping request from a dental group in Florida: three checked firms with fit scores of 92, 88 and 85.', $html );
}

/* ---------- Join · Your first week ---------- */

function gb_first_week() {
	$items = array( 'Meet your client lead and your first client’s story', 'Learn our research and writing standards', 'Shadow live conversations and calls', 'Ship your first approved piece of work' );
	$out   = '<ul class="fw">';
	foreach ( $items as $i => $it ) {
		$out .= '<li>' . gb_icon( 'check-circle', 20 ) . '<span>' . esc_html( $it ) . '</span></li>';
	}
	$out .= '</ul>';
	return gb_figure( 'Example first week: meet your client lead, learn the research and writing standards, shadow live conversations and ship your first approved piece of work.', gb_mock_open( 'Your first week', 'Example', 'fw-frame' ) . $out . gb_mock_close() );
}
