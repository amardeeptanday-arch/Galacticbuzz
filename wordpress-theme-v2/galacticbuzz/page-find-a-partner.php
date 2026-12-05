<?php
/**
 * Find a partner (/find-a-partner/). Layout: DESIGN.md §8.7. Copy: CONTENT.md §7.
 * The brief wizard posts as "brief" and is saved under Leads as "Partner brief".
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();

$gb_cats = array(
	'accounting' => array( 'ledger', 'Accounting outsourcing', array( 'Bookkeeping', 'Tax preparation', 'CPA back-office', 'Payroll', 'Month-end close' ), 'QuickBooks · Xero · NetSuite · UltraTax' ),
	'data'       => array( 'data', 'Data sourcing', array( 'AI training data', 'Labelling & annotation', 'Web data collection', 'B2B data enrichment' ), 'Quality sampling · Licensing checked · GDPR' ),
	'ai'         => array( 'spark', 'Agentic AI', array( 'Back-office AI agents', 'Document processing', 'Support automation', 'Workflow integration' ), 'Human review built in · Runs on your systems' ),
	'saas'       => array( 'layers', 'SaaS & software', array( 'Product builds', 'Team extension', 'QA & testing', 'Cloud & DevOps' ), 'NDA · IP assignment · SOC 2 on request' ),
);
// Hero sentence form: label => array( category, matching service chip ).
$gb_hero_svc = array(
	'Accounting outsourcing' => array( 'bookkeeping' => 'Bookkeeping', 'tax preparation' => 'Tax preparation', 'payroll' => 'Payroll' ),
	'Data sourcing'          => array( 'training data' => 'AI training data', 'data labelling' => 'Labelling & annotation', 'B2B data enrichment' => 'B2B data enrichment' ),
	'Agentic AI'             => array( 'an AI agent for back-office work' => 'Back-office AI agents', 'workflow automation' => 'Workflow integration' ),
	'SaaS & software'        => array( 'a SaaS product build' => 'Product builds', 'QA & testing' => 'QA & testing', 'cloud & DevOps' => 'Cloud & DevOps' ),
);
$gb_cat_of = array( 'Accounting outsourcing' => 'accounting', 'Data sourcing' => 'data', 'Agentic AI' => 'ai', 'SaaS & software' => 'saas' );
$gb_countries = array( 'the USA' => 'USA', 'the UK' => 'UK', 'Canada' => 'Canada', 'Australia' => 'Australia', 'the UAE' => 'UAE', 'another country' => 'Other' );
?>

<section class="hero dotted" aria-labelledby="hero-h">
	<div class="wrap hero__grid">
		<div class="hero__copy">
			<?php echo gb_eyebrow( 'For businesses hiring a vendor' ); ?>
			<h1 id="hero-h"><?php echo gb_h( 'Find a partner *you’d actually hire.*' ); ?></h1>
			<p class="lead">Accounting teams, data providers, AI builders and software developers. Tell us the job. We check the firms and introduce up to three that fit. Free for buyers.</p>
			<form class="sentence" id="heroBrief" autocomplete="off">
				<p class="sentence__line">
					<span>I need</span>
					<span class="sentence__sel"><select id="hb-svc" aria-label="Service">
						<?php foreach ( $gb_hero_svc as $gb_grp => $gb_opts ) : ?>
						<optgroup label="<?php echo esc_attr( $gb_grp ); ?>">
							<?php foreach ( $gb_opts as $gb_label => $gb_chip ) : ?>
							<option data-cat="<?php echo esc_attr( $gb_cat_of[ $gb_grp ] ); ?>" data-chip="<?php echo esc_attr( $gb_chip ); ?>"><?php echo esc_html( $gb_label ); ?></option>
							<?php endforeach; ?>
						</optgroup>
						<?php endforeach; ?>
					</select><?php echo gb_icon( 'chevron', 18 ); ?></span>
					<span>for my business in</span>
					<span class="sentence__sel"><select id="hb-country" aria-label="Country">
						<?php foreach ( $gb_countries as $gb_label => $gb_val ) : ?>
						<option value="<?php echo esc_attr( $gb_val ); ?>"><?php echo esc_html( $gb_label ); ?></option>
						<?php endforeach; ?>
					</select><?php echo gb_icon( 'chevron', 18 ); ?></span><span>.</span>
				</p>
				<div class="sentence__foot">
					<button class="btn btn--primary btn--lg" type="submit">Start my brief <?php echo gb_icon( 'arrow', 16, 'btn__ic' ); ?></button>
					<span class="sentence__note"><?php echo gb_icon( 'clock', 16 ); ?>About 2 minutes</span>
				</div>
			</form>
		</div>
		<div class="hero__visual">
			<span class="glow" aria-hidden="true"></span>
			<?php echo gb_v16_shortlist(); ?>
		</div>
	</div>
</section>

<section class="sec" aria-labelledby="how-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'How it works', 'From brief to *intro call.*', '', array( 'id' => 'how-h' ) ); ?>
		<?php
		echo gb_timeline( array(
			array( 'phase' => 'Step 1', 't' => 'Send a short brief', 'b' => 'What you need, the tools you use and your budget. No phone number needed.' ),
			array( 'phase' => 'Step 2', 't' => 'Get up to three firms', 'b' => 'A person on our team picks firms that fit and sends you the shortlist with notes.' ),
			array( 'phase' => 'Step 3', 't' => 'Meet the ones you like', 'b' => 'We set up the intro calls. You agree terms directly with the firm.', 'hl' => true ),
		) );
		?>
	</div>
</section>

<section class="sec sec--wash" aria-labelledby="cover-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'What we cover', 'Four specialties. *Other requests welcome.*', 'These are the areas where we know the firms best. Need something else? Describe it in your brief.', array( 'id' => 'cover-h' ) ); ?>
		<div class="grid2">
			<?php foreach ( $gb_cats as $gb_c ) : ?>
			<article class="card cat">
				<div class="vcard__top"><span class="ichip ichip--y"><?php echo gb_icon( $gb_c[0], 22 ); ?></span><h3><?php echo esc_html( $gb_c[1] ); ?></h3></div>
				<ul class="tags"><?php foreach ( $gb_c[2] as $gb_t ) : ?><li><?php echo esc_html( $gb_t ); ?></li><?php endforeach; ?></ul>
				<p class="cat__note"><?php echo esc_html( $gb_c[3] ); ?></p>
			</article>
			<?php endforeach; ?>
		</div>
		<div class="checks-row">
			<div class="card checkcard">
				<h3>How we check every firm</h3>
				<p>Before a firm reaches your shortlist, we check four things. You see the results with each introduction.</p>
				<ul class="checkcard__list">
					<li><?php echo gb_icon( 'check-circle', 22 ); ?><div><b>Company and history.</b> Registration, years trading, team size.</div></li>
					<li><?php echo gb_icon( 'check-circle', 22 ); ?><div><b>Client references.</b> We speak to two of their current clients.</div></li>
					<li><?php echo gb_icon( 'check-circle', 22 ); ?><div><b>Data security.</b> NDA, access controls, certificates.</div></li>
					<li><?php echo gb_icon( 'check-circle', 22 ); ?><div><b>Communication.</b> A call with the person who would run your work.</div></li>
				</ul>
			</div>
			<div class="card card--wash freecard">
				<?php echo gb_icon( 'shield', 28 ); ?>
				<h3 class="h4">Free for buyers</h3>
				<p>Firms pay to be in our network. You never pay us for an introduction.</p>
			</div>
		</div>
	</div>
</section>

<section class="sec" id="brief" aria-labelledby="brief-h">
	<div class="wrap">
		<?php echo gb_sec_head( '', 'Start *your brief.*', 'About two minutes. A person on our team reads every brief.', array( 'id' => 'brief-h' ) ); ?>
		<div class="wiz-layout">
			<div>
				<form class="card form wiz" id="matchWiz" data-form="brief" novalidate>
					<?php echo gb_hp(); ?>
					<div class="wiz__top" aria-hidden="true">
						<div class="wiz__bars"><i></i><i></i><i></i></div>
						<div class="wiz__labels"><span>1 · Need</span><span>2 · Details</span><span>3 · Contact</span></div>
					</div>
					<p class="sr-only" id="wizStatus" aria-live="polite"></p>

					<fieldset class="wstep" data-step="1">
						<legend class="wstep__h">What do you need help with?</legend>
						<div class="picks">
							<?php foreach ( $gb_cats as $gb_k => $gb_c ) : ?>
							<span class="pick"><input type="radio" name="cat" id="m-cat-<?php echo esc_attr( $gb_k ); ?>" value="<?php echo esc_attr( $gb_c[1] ); ?>" data-cat="<?php echo esc_attr( $gb_k ); ?>" data-key="Need"><label for="m-cat-<?php echo esc_attr( $gb_k ); ?>"><span class="ichip ichip--sm"><?php echo gb_icon( $gb_c[0], 18 ); ?></span><?php echo esc_html( $gb_c[1] ); ?></label></span>
							<?php endforeach; ?>
							<span class="pick"><input type="radio" name="cat" id="m-cat-other" value="Something else" data-cat="other" data-key="Need"><label for="m-cat-other"><span class="ichip ichip--sm"><?php echo gb_icon( 'question', 18 ); ?></span>Something else</label></span>
						</div>
						<?php foreach ( $gb_cats as $gb_k => $gb_c ) : ?>
						<div data-show-if="<?php echo esc_attr( $gb_k ); ?>"><?php echo gb_chips( 'svc-' . $gb_k, 'Services', $gb_c[2], 'checkbox', array( 'optional' => true, 'cls' => 'svc' ) ); ?></div>
						<?php endforeach; ?>
						<div data-show-if="other"><?php echo gb_input( 'm-other', 'What do you need?', array( 'placeholder' => 'e.g. a market research team, a recruitment partner' ) ); ?></div>
					</fieldset>

					<fieldset class="wstep" data-step="2">
						<legend class="wstep__h">A few details</legend>
						<div class="row2">
							<?php echo gb_input( 'm-tools', 'Tools or tech stack', array( 'req' => false, 'placeholder' => 'e.g. QuickBooks Online, or React + AWS' ) ); ?>
							<?php echo gb_select( 'm-country', 'Where is your business?', array( 'USA', 'UK', 'Canada', 'Australia', 'UAE', 'Other' ), array( 'placeholder' => '' ) ); ?>
						</div>
						<?php echo gb_chips( 'm-budget', 'Monthly budget in USD', array( 'Under $1K', '$1–2K', '$2–4K', '$4–10K', '$10–20K', '$20K+' ), 'radio', array( 'optional' => true ) ); ?>
						<?php echo gb_chips( 'm-when', 'When do you want to start?', array( 'ASAP', 'This month', '1–3 months', 'Just exploring' ), 'radio', array( 'optional' => true ) ); ?>
						<?php echo gb_textarea( 'm-notes', 'Anything else?', array( 'req' => false, 'placeholder' => 'A few lines about the work' ) ); ?>
					</fieldset>

					<fieldset class="wstep" data-step="3">
						<legend class="wstep__h">Where should we send your shortlist?</legend>
						<div class="row2">
							<?php echo gb_input( 'm-name', 'Name', array( 'autocomplete' => 'name' ) ); ?>
							<?php echo gb_input( 'm-co', 'Company', array( 'autocomplete' => 'organization' ) ); ?>
						</div>
						<div class="row2">
							<?php echo gb_input( 'm-email', 'Work email', array( 'type' => 'email', 'autocomplete' => 'email' ) ); ?>
							<?php echo gb_input( 'm-web', 'Website', array( 'type' => 'url', 'req' => false, 'autocomplete' => 'url' ) ); ?>
						</div>
						<?php echo gb_consent( 'm-consent', 'Consent to share brief with shortlist', 'Share my brief with the firms on my shortlist. See the <a href="' . gb_url( 'privacy-policy' ) . '">privacy policy</a>.' ); ?>
					</fieldset>

					<div class="wiz__foot">
						<p class="err" role="alert" hidden></p>
						<div class="wiz__btns">
							<button class="btn btn--secondary btn--sm" type="button" data-back><?php echo gb_icon( 'arrow', 16, 'btn__ic btn__ic--back' ); ?>Back</button>
							<span class="wiz__hint" id="wizHint"></span>
							<button class="btn btn--primary btn--md" type="submit" data-next><span class="btn__label">Continue</span> <?php echo gb_icon( 'arrow', 16, 'btn__ic' ); ?></button>
						</div>
					</div>
				</form>
				<?php
				echo gb_done_panel(
					'briefDone',
					'Brief received',
					'Thanks<span id="ty-name"></span>. We’re on it.',
					'A copy is on its way to <b id="ty-email">your inbox</b>.',
					array( 'We read your brief, and may email one or two questions.', 'You get your shortlist: up to three firms, with our notes.', 'You meet the ones you like. We set up the calls.' ),
					'<button class="btn btn--secondary btn--md" type="button" id="briefAgain">Send another brief</button>'
				);
				?>
			</div>
			<aside class="sumcard" aria-labelledby="sum-h">
				<h3 class="h4" id="sum-h">Your brief</h3>
				<dl>
					<div><dt>Need</dt><dd id="sum-cat" class="empty">Not chosen yet</dd></div>
					<div><dt>Services</dt><dd id="sum-svc" class="empty">—</dd></div>
					<div><dt>Details</dt><dd id="sum-det" class="empty">—</dd></div>
					<div><dt>Company</dt><dd id="sum-co" class="empty">—</dd></div>
				</dl>
				<?php echo gb_checks( array( 'Free for buyers', 'Read by a person', 'Shared only with your shortlist' ), 'checks--sm' ); ?>
			</aside>
		</div>
	</div>
</section>

<section class="sec sec--wash" aria-labelledby="pfaq-h">
	<div class="wrap split split--5-7 faq-split">
		<div class="faq-split__head"><?php echo gb_sec_head( 'FAQ', 'Questions *from buyers.*', '', array( 'id' => 'pfaq-h' ) ); ?></div>
		<?php echo gb_faq( gb_partner_faq() ); ?>
	</div>
</section>

<?php
get_footer();
