<?php
/**
 * Editable site content that several templates share. Each list lives in
 * one function: change it here and every page that uses it follows.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Industries we serve (Who we serve cards, homepage wall and ribbon).
 *
 * slug  = anchor on /who-we-serve/ (e.g. /who-we-serve/#saas)
 * n     = card title, short = name on the homepage wall and ribbon
 * ic    = icon from template-parts/sprite.php
 * to    = "Sells to", mix = "Usually starts with", angle = example angle
 * extra = optional line under the title
 */
function gb_verticals() {
	return array(
		array(
			'slug'  => 'offshore-accounting',
			'n'     => 'Offshore accounting firms',
			'short' => 'Offshore accounting',
			'ic'    => 'ledger',
			'to'    => 'US CPA firms and UK accountancy practices',
			'mix'   => array( 'LinkedIn', 'Email' ),
			'angle' => 'Tax-season capacity, and month-end close done by day 5.',
			'extra' => 'We started with CPA, CFO and fintech firms. Accounting and finance is still our deepest vertical.',
		),
		array(
			'slug'  => 'it-services',
			'n'     => 'IT services & software',
			'short' => 'IT services & software',
			'ic'    => 'code',
			'to'    => 'CTOs and VPs of Engineering at US and UK mid-market companies',
			'mix'   => array( 'LinkedIn', 'Email', 'Calling' ),
			'angle' => 'Delivery capacity with real time-zone overlap.',
		),
		array(
			'slug'  => 'saas',
			'n'     => 'SaaS founders',
			'short' => 'SaaS founders',
			'ic'    => 'layers',
			'to'    => 'Buyers found by role, company size and the tools they already use',
			'mix'   => array( 'LinkedIn', 'Branding' ),
			'angle' => 'Founder-led selling, without the founder spending every evening on it.',
		),
		array(
			'slug'  => 'fractional-cfo',
			'n'     => 'Fractional CFOs',
			'short' => 'Fractional CFOs',
			'ic'    => 'chart',
			'to'    => 'Founders of seed to Series B startups',
			'mix'   => array( 'LinkedIn', 'Branding' ),
			'angle' => 'Board-ready numbers before the next raise.',
		),
		array(
			'slug'  => 'design-studios',
			'n'     => 'Design studios',
			'short' => 'Design studios',
			'ic'    => 'pen',
			'to'    => 'Heads of Marketing and founders planning a launch or rebrand',
			'mix'   => array( 'LinkedIn', 'Branding' ),
			'angle' => 'Work that speaks for itself, in front of the right people.',
		),
		array(
			'slug'  => 'data-engineering',
			'n'     => 'Data engineering consultants',
			'short' => 'Data engineering',
			'ic'    => 'data',
			'to'    => 'Heads of Data and CTOs',
			'mix'   => array( 'LinkedIn', 'Email' ),
			'angle' => 'Warehouse migrations and pipelines that stop breaking.',
		),
		array(
			'slug'  => 'ai-ml',
			'n'     => 'AI / ML startups',
			'short' => 'AI / ML startups',
			'ic'    => 'spark',
			'to'    => 'Heads of Operations and CTOs with manual workflows',
			'mix'   => array( 'LinkedIn', 'Email', 'Calling' ),
			'angle' => 'A pilot on one painful workflow, live in weeks.',
		),
		array(
			'slug'  => 'proptech',
			'n'     => 'PropTech',
			'short' => 'PropTech',
			'ic'    => 'building',
			'to'    => 'Property managers, brokerages and developers',
			'mix'   => array( 'Email', 'Calling' ),
			'angle' => 'Less admin per unit, without adding headcount.',
		),
	);
}

/**
 * Roles on Work with us (/join/#roles). Add, remove or reword a role here.
 *
 * key  = used by the "Apply for this role" link to preselect the form chip
 * chip = the matching answer in the application form's "Which role?" question
 */
function gb_roles() {
	return array(
		array(
			'key'  => 'research',
			'n'    => 'Research analyst',
			'chip' => 'Research analyst',
			'do'   => 'Build target lists, verify contacts and write the research notes every message starts from.',
			'look' => 'Curiosity, accuracy and a feel for what makes a company tick.',
		),
		array(
			'key'  => 'bd',
			'n'    => 'BD and outreach specialist',
			'chip' => 'BD and outreach',
			'do'   => 'Run LinkedIn and email outreach on client profiles, manage inboxes and hand over warm conversations.',
			'look' => 'Clear written English, good judgement and calm follow-through.',
		),
		array(
			'key'  => 'calling',
			'n'    => 'Cold caller',
			'chip' => 'Cold calling',
			'do'   => 'Make researched calls to prospects in the US, UK, UAE and Australia and book meetings.',
			'look' => 'Confidence on the phone, good listening and comfort with “not now”.',
		),
		array(
			'key'  => 'copy',
			'n'    => 'Copywriter',
			'chip' => 'Copywriting',
			'do'   => 'Write messages, sequences, profiles and posts in each client’s voice.',
			'look' => 'Short, plain writing and the ability to sound like someone else.',
		),
		array(
			'key'  => 'success',
			'n'    => 'Client success lead',
			'chip' => 'Client success',
			'do'   => 'Own client relationships, run weekly reports and check-ins, and keep every channel on track.',
			'look' => 'Organisation, clear communication and commercial sense.',
		),
	);
}

/**
 * Homepage FAQ. Answers are plain text.
 */
function gb_home_faq() {
	$t = gb_mod( 'launch_time' );
	return array(
		array( 'Do you really send from my profile?', 'Yes. LinkedIn outreach runs from your own profile, and cold email from domains we set up in your brand. You approve the messaging first. That’s why the relationships stay yours.' ),
		array( 'Is any of it automated?', 'Not the conversations. People research, write and reply on LinkedIn, with no bots or automation tools on your account. We automate the plumbing around it: CRM updates, enrichment, reminders and lead scoring.' ),
		array( 'Will cold email hurt my main domain?', 'Your main domain never sends cold email. We send from separate domains that we set up, authenticate and warm, and we watch their health every day.' ),
		array( 'How much of my time does it take?', 'A kickoff call, one round of approvals, then the meetings. After that, a weekly report and a short regular check-in.' ),
		array( 'When do meetings start?', 'First sequences go live within ' . $t . ' of kickoff. Month one is warm-up, month two brings the first meetings, and it builds from there.' ),
		array( 'What happens to the conversations if we stop?', 'They stay with you. Connections and threads live on your profile, and every contact and note lives in your CRM.' ),
		array( 'How do you charge?', 'A monthly retainer plus commission, so we do well when you do. We scope it with you on a call.' ),
		array( 'Which markets do you cover?', 'The US, UK, UAE and Australia. We time sends and calls to your buyers’ business hours.' ),
	);
}

/**
 * Find a partner FAQ.
 */
function gb_partner_faq() {
	return array(
		array( 'Is it really free?', 'Yes. Firms pay to be in our network. You agree fees directly with the firm you hire.' ),
		array( 'Who sees my brief?', 'Only our team, and then only the firms on your shortlist. We don’t sell or publish briefs.' ),
		array( 'What if none of the firms fit?', 'Tell us why and we’ll look again.' ),
		array( 'Do the firms work on our hours?', 'You set the overlap you need, and we only suggest firms that can meet it.' ),
	);
}

/**
 * Initials for avatar circles.
 */
function gb_initials( $name ) {
	$parts = preg_split( '/\s+/', trim( (string) $name ) );
	$out   = '';
	foreach ( array_slice( array_filter( $parts ), 0, 2 ) as $p ) {
		$p    = preg_replace( '/[^\p{L}\p{N}]/u', '', $p );
		$out .= function_exists( 'mb_substr' ) ? mb_substr( $p, 0, 1 ) : substr( $p, 0, 1 );
	}
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $out ? $out : 'GB' ) : strtoupper( $out ? $out : 'GB' );
}
