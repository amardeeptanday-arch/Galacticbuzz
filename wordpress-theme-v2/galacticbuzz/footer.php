<?php
/**
 * Site footer (DESIGN.md §4.15), the team profile pop-up and the toast.
 * Footer links: edit the $gb_cols array below.
 */
$gb_li   = gb_mod( 'linkedin' );
$gb_cols = array(
	'Services' => array(
		array( 'LinkedIn outreach', gb_url( 'services', 'linkedin' ) ),
		array( 'Cold email', gb_url( 'services', 'cold-email' ) ),
		array( 'Cold calling', gb_url( 'services', 'cold-calling' ) ),
		array( 'Branding & content', gb_url( 'services', 'branding' ) ),
		array( 'BD automation', gb_url( 'services', 'automation' ) ),
	),
	'Company'  => array(
		array( 'Team', gb_url( 'about' ) ),
		array( 'Who we serve', gb_url( 'who-we-serve' ) ),
		array( 'Work with us', gb_url( 'join' ) ),
		array( 'Get started', gb_url( 'contact' ) ),
	),
	'More'     => array_filter( array(
		array( 'Find a partner', gb_url( 'find-a-partner' ) ),
		$gb_li ? array( 'LinkedIn ↗', esc_url( $gb_li ), true ) : null,
		array( 'Privacy', gb_url( 'privacy-policy' ) ),
		array( 'Terms', gb_url( 'terms' ) ),
	) ),
);
?>
</main>

<footer class="site-foot">
	<div class="wrap">
		<div class="foot-top">
			<div class="foot-brand">
				<a class="foot-logo" href="<?php echo gb_url( '' ); ?>" aria-label="Galactic Buzz home">
					<img src="<?php echo esc_url( gb_logo_url( 192 ) ); ?>" width="40" height="40" alt="" loading="lazy">
					<span class="wordmark" aria-hidden="true">Galactic Buzz</span>
				</a>
				<p>Your embedded GTM team. We run the outreach under your name. You keep the relationships.</p>
				<?php echo gb_btn( 'Book a call', gb_url( 'contact', 'book' ), 'primary', 'md' ); // phpcs:ignore -- escaped in helper. ?>
			</div>
			<nav class="foot-cols" aria-label="Footer">
				<?php foreach ( $gb_cols as $gb_h => $gb_links ) : ?>
				<div>
					<h2 class="foot-h"><?php echo esc_html( $gb_h ); ?></h2>
					<ul>
						<?php foreach ( $gb_links as $gb_l ) : ?>
						<li><a href="<?php echo $gb_l[1]; // phpcs:ignore -- escaped above. ?>"<?php echo ! empty( $gb_l[2] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $gb_l[0] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php endforeach; ?>
			</nav>
		</div>
		<div class="foot-bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Galactic Buzz LLP · galacticbuzz.io</span>
			<?php if ( $gb_li ) : ?><a href="<?php echo esc_url( $gb_li ); ?>" target="_blank" rel="noopener">LinkedIn ↗</a><?php endif; ?>
		</div>
	</div>
	<div class="foot-giant" aria-hidden="true">Galactic Buzz</div>
</footer>

<dialog class="pmodal" id="profileModal" aria-labelledby="pmName">
	<button class="pmodal__x" type="button" data-close aria-label="Close profile"><?php echo gb_icon( 'close', 20 ); // phpcs:ignore ?></button>
	<div id="profileBody"></div>
</dialog>
<div class="toast" id="toast" role="status" aria-live="polite"><?php echo gb_icon( 'check', 16 ); // phpcs:ignore ?><span class="toast__t"></span></div>
<?php wp_footer(); ?>
</body>
</html>
