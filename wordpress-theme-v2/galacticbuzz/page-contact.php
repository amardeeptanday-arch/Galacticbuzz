<?php
/**
 * Get started (/contact/, page title "Get started"). Layout: DESIGN.md §8.6.
 * Copy: CONTENT.md §6. Contact details come from Appearance > Customize >
 * Galactic Buzz > Contact & booking.
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();
$gb_booking = trim( (string) gb_mod( 'booking_url' ) );
$gb_email   = gb_mod( 'contact_email' );
$gb_phones  = array_filter( array( gb_mod( 'phone' ), gb_mod( 'phone2' ) ) );
$gb_li      = gb_mod( 'linkedin' );
$gb_reply   = gb_mod( 'reply_time' );

$gb_embed = '';
if ( $gb_booking ) {
	$gb_embed = $gb_booking;
	if ( false !== strpos( $gb_booking, 'calendly.com' ) ) {
		$gb_embed = add_query_arg( array( 'embed_type' => 'Inline', 'embed_domain' => wp_parse_url( home_url(), PHP_URL_HOST ), 'hide_gdpr_banner' => '1' ), $gb_booking );
	}
}
?>

<section class="hero hero--center dotted" aria-labelledby="hero-h">
	<div class="wrap hero__center">
		<?php echo gb_eyebrow( 'Get started' ); ?>
		<h1 id="hero-h"><?php echo gb_h( 'Let’s talk about *your pipeline.*' ); ?></h1>
		<p class="lead">Book a 30-minute call or send a message. You’ll talk to a person, not a sales script.</p>
		<div class="routes">
			<a class="card card--ink route" href="#book">
				<span class="mono-label">Grow your pipeline</span>
				<h2 class="h3">Book a call</h2>
				<p>30 minutes on your buyers, your channels and what month one looks like.</p>
				<span class="route__go">Pick a time <?php echo gb_icon( 'arrow', 16 ); ?></span>
			</a>
			<a class="card route" href="#message">
				<span class="mono-label">Anything else</span>
				<h2 class="h3">Send a message</h2>
				<p>Partnerships, press, careers or a quick question.</p>
				<span class="route__go">Write to us <?php echo gb_icon( 'arrow', 16 ); ?></span>
			</a>
			<a class="card card--wash route" href="<?php echo gb_url( 'find-a-partner' ); ?>">
				<span class="mono-label">Hiring a vendor?</span>
				<h2 class="h3">Find a partner</h2>
				<p>Looking for an accounting, data, AI or software firm? We can introduce you.</p>
				<span class="route__go">Start a brief <?php echo gb_icon( 'arrow', 16 ); ?></span>
			</a>
		</div>
	</div>
</section>

<section class="sec" id="book" aria-labelledby="book-h">
	<div class="wrap split split--5-7">
		<div class="book__text">
			<?php echo gb_sec_head( 'Book a call', 'Thirty minutes. *A clear plan.*', 'We’ll look at who you sell to, which channels fit, and what your first month would look like.', array( 'id' => 'book-h' ) ); ?>
			<h3 class="h4 bring-h">Bring to the call</h3>
			<?php echo gb_checks( array( 'Your three best clients, and why they bought.', 'The markets you want to grow in.', 'Your LinkedIn profile link.' ) ); ?>
		</div>
		<div>
			<?php if ( $gb_embed ) : ?>
			<div class="mock cal-frame">
				<div class="mock__bar"><span class="mock__dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="mock__title">Book a time</span></div>
				<iframe src="<?php echo esc_url( $gb_embed ); ?>" title="Book a time" loading="lazy" width="100%" height="680"></iframe>
			</div>
			<p class="cal-note">Can’t find a time that works? <?php echo gb_text_link( 'Send a message', '#message' ); ?></p>
			<?php else : ?>
			<form class="card form" id="callForm" data-form="call" novalidate>
				<?php echo gb_hp(); ?>
				<div class="form__intro"><h3>Request a call</h3><p>Pick a preferred time and we’ll confirm by email.</p></div>
				<div class="row2">
					<?php echo gb_input( 'c-name', 'Your name', array( 'autocomplete' => 'name' ) ); ?>
					<?php echo gb_input( 'c-email', 'Work email', array( 'type' => 'email', 'autocomplete' => 'email' ) ); ?>
				</div>
				<div class="row2">
					<?php echo gb_input( 'c-firm', 'Firm name', array( 'autocomplete' => 'organization' ) ); ?>
					<?php echo gb_input( 'c-web', 'Website', array( 'type' => 'url', 'req' => false, 'autocomplete' => 'url', 'placeholder' => 'yourfirm.com' ) ); ?>
				</div>
				<?php echo gb_select( 'c-ind', 'Your industry', array( 'Offshore accounting', 'IT services & software', 'SaaS', 'Fractional CFO or finance', 'Design studio', 'Data engineering', 'AI / ML', 'PropTech', 'Other B2B service' ) ); ?>
				<?php echo gb_chips( 'c-mkt', 'Where do you want clients?', array( 'US', 'UK', 'UAE', 'Australia', 'Other' ), 'checkbox', array( 'optional' => true ) ); ?>
				<?php echo gb_chips( 'c-ch', 'Channels you’re interested in', array( 'LinkedIn', 'Cold email', 'Cold calling', 'Branding & content', 'BD automation', 'Not sure yet' ), 'checkbox', array( 'optional' => true ) ); ?>
				<div class="row2">
					<?php echo gb_input( 'c-day', 'Preferred day', array( 'type' => 'date', 'attrs' => 'min="' . esc_attr( gmdate( 'Y-m-d' ) ) . '"' ) ); ?>
					<?php echo gb_select( 'c-tz', 'Your time zone', array( 'ET', 'CT', 'MT', 'PT', 'UK', 'UAE', 'AEST/AEDT', 'IST', 'Other' ), array( 'placeholder' => 'Choose…', 'req' => false ) ); ?>
				</div>
				<?php echo gb_chips( 'c-time', 'Preferred time', array( 'Morning', 'Afternoon', 'Evening' ), 'radio', array( 'optional' => true ) ); ?>
				<?php echo gb_submit_row( 'Request a call', $gb_reply ); ?>
			</form>
			<?php
			echo gb_done_panel(
				'callDone',
				'Request sent',
				'Thanks. We’ll confirm a time by email.',
				'Before the call, send us your LinkedIn profile and your three best clients if you can.',
				array( 'We confirm a time, usually within one working day.', 'We review your profile and market before the call.', 'On the call, we map your first month.' )
			);
			?>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="sec sec--wash" id="message" aria-labelledby="msg-h">
	<div class="wrap split split--7-5">
		<div>
			<div class="form-head">
				<?php echo gb_sec_head( 'Send a message', 'How can *we help?*', '', array( 'id' => 'msg-h' ) ); ?>
			</div>
			<form class="card form" id="msgForm" data-form="message" novalidate>
				<?php echo gb_hp(); ?>
				<?php echo gb_chips( 'm-topic', 'Topic', array( 'Outbound for my firm', 'Partnership', 'Careers', 'Press', 'Something else' ), 'radio', array( 'checked' => array( 'Outbound for my firm' ) ) ); ?>
				<div class="row2">
					<?php echo gb_input( 'm-name', 'Name', array( 'autocomplete' => 'name' ) ); ?>
					<?php echo gb_input( 'm-email', 'Email', array( 'type' => 'email', 'autocomplete' => 'email' ) ); ?>
				</div>
				<?php echo gb_input( 'm-company', 'Company', array( 'req' => false, 'autocomplete' => 'organization' ) ); ?>
				<?php echo gb_textarea( 'm-msg', 'Message', array( 'placeholder' => 'A few lines is plenty.' ) ); ?>
				<?php echo gb_submit_row( 'Send message', $gb_reply ); ?>
			</form>
			<?php
			echo gb_done_panel(
				'msgDone',
				'Message sent',
				'Thanks. We’ve got your message.',
				'We’ll reply to the email you gave us.',
				array(),
				'<button class="btn btn--secondary btn--md" type="button" id="msgAgain">Send another</button>'
			);
			?>
		</div>
		<aside class="card cdetails" aria-labelledby="cd-h">
			<h3 id="cd-h">Contact details</h3>
			<dl>
				<?php if ( $gb_email ) : ?>
				<div><dt>Email</dt><dd class="cdetails__row"><a href="mailto:<?php echo esc_attr( antispambot( $gb_email ) ); ?>"><?php echo esc_html( antispambot( $gb_email ) ); ?></a><button class="btn btn--secondary btn--sm" type="button" id="copyEmail" data-email="<?php echo esc_attr( $gb_email ); ?>"><?php echo gb_icon( 'copy', 16 ); ?>Copy</button></dd></div>
				<?php endif; ?>
				<?php if ( $gb_phones ) : ?>
				<div><dt>Phone / WhatsApp</dt><dd class="cdetails__phones"><?php foreach ( $gb_phones as $gb_p ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $gb_p ) ); ?>"><?php echo esc_html( $gb_p ); ?></a><?php endforeach; ?></dd></div>
				<?php endif; ?>
				<?php if ( $gb_li ) : ?>
				<div><dt>LinkedIn</dt><dd><a href="<?php echo esc_url( $gb_li ); ?>" target="_blank" rel="noopener">Galactic Buzz <?php echo gb_icon( 'arrow-up-right', 16 ); ?></a></dd></div>
				<?php endif; ?>
				<?php $gb_hours = gb_mod( 'hours' ); if ( $gb_hours ) : ?>
				<div><dt>Hours</dt><dd><?php echo esc_html( $gb_hours ); ?></dd></div>
				<?php endif; ?>
			</dl>
			<?php if ( $gb_reply ) : ?><p class="cdetails__reply"><?php echo gb_icon( 'clock', 16 ); ?><?php echo esc_html( $gb_reply ); ?></p><?php endif; ?>
		</aside>
	</div>
</section>

<section class="sec sec--tight" aria-labelledby="fp-h">
	<div class="wrap">
		<div class="card card--wash strip">
			<div><h2 class="h3" id="fp-h">Looking to hire a firm, not grow one?</h2><p>We introduce businesses to vetted accounting, data, AI and software firms. Free for buyers.</p></div>
			<?php echo gb_btn( 'Find a partner', gb_url( 'find-a-partner' ), 'secondary', 'md' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
