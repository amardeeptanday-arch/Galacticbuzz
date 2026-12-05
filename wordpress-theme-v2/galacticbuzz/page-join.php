<?php
/**
 * Work with us (/join/). Layout: DESIGN.md §8.5. Copy: CONTENT.md §5.
 * Roles come from gb_roles() in inc/content.php. The form posts as "join"
 * and is saved under Leads as "Job application".
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();
$gb_mail  = gb_mod( 'contact_email' );
$gb_chips = array();
foreach ( gb_roles() as $gb_r ) {
	$gb_chips[] = $gb_r['chip'];
}
$gb_chips[] = 'Something else';
?>

<section class="hero dotted" aria-labelledby="hero-h">
	<div class="wrap hero__grid hero__grid--7-5">
		<div class="hero__copy">
			<?php echo gb_eyebrow( 'Work with us' ); ?>
			<h1 id="hero-h"><?php echo gb_h( 'Do the work *behind the pipeline.*' ); ?></h1>
			<p class="lead">We’re researchers, writers, callers and client leads who run outbound for B2B service firms in the US, UK, UAE and Australia. We hire people who care about the details.</p>
			<div class="btn-row">
				<?php echo gb_btn( 'See open roles', '#roles', 'primary', 'lg' ); ?>
				<?php echo gb_btn( 'Apply now', '#apply', 'secondary', 'lg', '' ); ?>
			</div>
		</div>
		<div class="hero__visual hero__visual--fw">
			<span class="glow" aria-hidden="true"></span>
			<?php echo gb_first_week(); ?>
		</div>
	</div>
</section>

<section class="sec" id="culture" aria-labelledby="cu-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'What it’s like', 'Craft over volume. *Every time.*', '', array( 'id' => 'cu-h' ) ); ?>
		<div class="grid2">
			<?php
			$gb_cu = array(
				array( 'pen', 'Real names on the line.', 'You work on real firms’ profiles and inboxes. Judgement matters more than speed.' ),
				array( 'layers', 'Every channel, one team.', 'LinkedIn, email, calls and content sit side by side, so you learn how they fit together.' ),
				array( 'check-circle', 'Clear standards, clear feedback.', 'You know what good looks like, and you hear how you’re doing.' ),
				array( 'globe', 'Four markets.', 'You’ll work with buyers in the US, UK, UAE and Australia, on their hours.' ),
			);
			foreach ( $gb_cu as $gb_c ) :
				?>
			<article class="card culture"><span class="ichip ichip--y"><?php echo gb_icon( $gb_c[0], 22 ); ?></span><h3><?php echo esc_html( $gb_c[1] ); ?></h3><p><?php echo esc_html( $gb_c[2] ); ?></p></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec sec--wash" id="roles" aria-labelledby="ro-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Roles', 'Who we *hire.*', 'We hire for these roles through the year. Don’t see yours? Apply anyway and tell us what you’d do.', array( 'id' => 'ro-h' ) ); ?>
		<div class="roles">
			<div class="roles__labels" aria-hidden="true"><span>Role</span><span>What you’ll do</span><span>What we look for</span></div>
			<?php foreach ( gb_roles() as $gb_r ) : ?>
			<article class="card role">
				<h3><?php echo esc_html( $gb_r['n'] ); ?></h3>
				<div class="role__c"><p class="role__l">What you’ll do</p><p><?php echo esc_html( $gb_r['do'] ); ?></p></div>
				<div class="role__c"><p class="role__l">What we look for</p><p><?php echo esc_html( $gb_r['look'] ); ?></p></div>
				<a class="tlink role__apply" href="#apply" data-role="<?php echo esc_attr( $gb_r['key'] ); ?>" data-chip="<?php echo esc_attr( $gb_r['chip'] ); ?>">Apply for this role <span class="sr-only">: <?php echo esc_html( $gb_r['n'] ); ?></span><?php echo gb_icon( 'arrow', 16 ); ?></a>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec" id="hiring" aria-labelledby="hi-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Hiring', 'Four steps. *No surprises.*', '', array( 'id' => 'hi-h' ) ); ?>
		<?php
		echo gb_timeline( array(
			array( 'phase' => 'Step 1', 't' => 'Apply', 'b' => 'A short form. A link to your LinkedIn profile is enough; a CV is optional.' ),
			array( 'phase' => 'Step 2', 't' => 'A short task', 'b' => 'A small, real-world exercise for your role, so we see how you think.' ),
			array( 'phase' => 'Step 3', 't' => 'Conversations', 'b' => 'Meet the people you’d work with. Ask us anything.' ),
			array( 'phase' => 'Step 4', 't' => 'Offer', 'b' => 'A clear offer and a planned first week.', 'hl' => true ),
		) );
		?>
		<p class="note"><?php echo gb_icon( 'check-circle', 18 ); ?>We read every application.</p>
	</div>
</section>

<section class="sec sec--wash" id="apply" aria-labelledby="ap-h">
	<div class="wrap split split--7-5">
		<div>
			<div class="form-head">
				<h2 id="ap-h"><?php echo gb_h( 'Apply to *Galactic Buzz.*' ); ?></h2>
				<p class="lead">About five minutes.</p>
			</div>
			<form class="card form" id="joinForm" data-form="join" novalidate>
				<?php echo gb_hp(); ?>
				<div class="row2">
					<?php echo gb_input( 'j-name', 'Full name', array( 'autocomplete' => 'name' ) ); ?>
					<?php echo gb_input( 'j-email', 'Email', array( 'type' => 'email', 'autocomplete' => 'email' ) ); ?>
				</div>
				<div class="row2">
					<?php echo gb_input( 'j-phone', 'Phone or WhatsApp', array( 'type' => 'tel', 'req' => false, 'autocomplete' => 'tel' ) ); ?>
					<?php echo gb_input( 'j-city', 'Where are you based?', array( 'placeholder' => 'City, country', 'autocomplete' => 'address-level2' ) ); ?>
				</div>
				<?php echo gb_chips( 'j-role', 'Which role?', $gb_chips, 'radio', array( 'req' => true ) ); ?>
				<div class="row2">
					<?php echo gb_input( 'j-linkedin', 'LinkedIn profile', array( 'type' => 'url', 'placeholder' => 'https://www.linkedin.com/in/…', 'autocomplete' => 'url' ) ); ?>
					<?php echo gb_input( 'j-cv', 'CV or portfolio link', array( 'type' => 'url', 'req' => false, 'placeholder' => 'Google Drive, Dropbox or your site' ) ); ?>
				</div>
				<div class="row2">
					<?php echo gb_select( 'j-exp', 'Relevant experience', array( 'Less than 1 year', '1–3 years', '3–5 years', '5+ years' ) ); ?>
					<?php echo gb_select( 'j-start', 'When could you start?', array( 'Now', 'Within a month', 'In 1–3 months', 'Just exploring' ), array( 'req' => false ) ); ?>
				</div>
				<?php echo gb_textarea( 'j-proud', 'Tell us about a piece of outreach, writing or a call you’re proud of', array( 'help' => 'A few lines is fine.' ) ); ?>
				<?php echo gb_consent( 'j-consent', 'Consent to store application', 'I agree that Galactic Buzz can store my application to consider me for roles. See the <a href="' . gb_url( 'privacy-policy' ) . '">privacy policy</a>.' ); ?>
				<?php echo gb_submit_row( 'Send application', 'No CV needed to apply.' ); ?>
			</form>
			<?php
			echo gb_done_panel(
				'joinDone',
				'Application received',
				'Thanks<span class="done__name"></span>. We’ve got it.',
				'We’ll be in touch by email. If your role is a fit, the next step is a short task.',
				array(),
				gb_btn( 'Back to the homepage', gb_url( '' ), 'secondary', 'md', '' )
			);
			?>
		</div>
		<aside class="card card--ink look" aria-labelledby="look-h">
			<h3 id="look-h">What we look for</h3>
			<?php echo gb_checks( array( 'Clear, plain English', 'Care for the details', 'Curiosity about how businesses buy', 'Calm follow-through' ) ); ?>
			<?php if ( $gb_mail ) : ?>
			<p class="look__mail">Prefer email? Write to <a href="mailto:<?php echo esc_attr( antispambot( $gb_mail ) ); ?>?subject=Careers"><?php echo esc_html( antispambot( $gb_mail ) ); ?></a> with “Careers” in the subject.</p>
			<?php endif; ?>
		</aside>
	</div>
</section>

<?php
get_footer();
