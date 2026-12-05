<?php
/**
 * Who we serve (/who-we-serve/). Layout: DESIGN.md §8.3. Copy: CONTENT.md §3.
 * The industry cards come from gb_verticals() in inc/content.php.
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();
?>

<section class="hero dotted" aria-labelledby="hero-h">
	<div class="wrap hero__grid hero__grid--7-5">
		<div class="hero__copy">
			<?php echo gb_eyebrow( 'Who we serve' ); ?>
			<h1 id="hero-h"><?php echo gb_h( 'B2B service firms, *selling to decision-makers.*' ); ?></h1>
			<p class="lead">Who our clients sell to, the angle that tends to open doors, and the channel mix we usually start with.</p>
		</div>
		<nav class="hero__visual" aria-label="Jump to an industry">
			<ul class="wall wall--compact">
				<?php foreach ( gb_verticals() as $gb_v ) : ?>
				<li><a href="#<?php echo esc_attr( $gb_v['slug'] ); ?>"><?php echo gb_icon( $gb_v['ic'], 20 ); ?><span><?php echo esc_html( $gb_v['short'] ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</section>

<section class="sec" id="verticals" aria-labelledby="vert-h">
	<div class="wrap">
		<h2 class="sr-only" id="vert-h">Industries</h2>
		<p class="intro-line">Eight kinds of firm we know well. Selling a different B2B service? <?php echo gb_text_link( 'Ask us', gb_url( 'contact', 'message' ) ); ?></p>
		<div class="verticals">
			<?php foreach ( gb_verticals() as $gb_i => $gb_v ) : ?>
			<article class="card vcard<?php echo 0 === $gb_i ? ' vcard--wide' : ''; ?>" id="<?php echo esc_attr( $gb_v['slug'] ); ?>">
				<div class="vcard__top"><span class="ichip ichip--y"><?php echo gb_icon( $gb_v['ic'], 22 ); ?></span><h3><?php echo esc_html( $gb_v['n'] ); ?></h3></div>
				<?php if ( ! empty( $gb_v['extra'] ) ) : ?><p class="vcard__extra"><?php echo esc_html( $gb_v['extra'] ); ?></p><?php endif; ?>
				<div class="vcard__body">
					<dl class="vcard__dl">
						<div><dt>Sells to</dt><dd><?php echo esc_html( $gb_v['to'] ); ?></dd></div>
						<div><dt>Usually starts with</dt><dd><ul class="mix"><?php foreach ( $gb_v['mix'] as $gb_m ) : ?><li><?php echo esc_html( $gb_m ); ?></li><?php endforeach; ?></ul></dd></div>
					</dl>
					<div class="vcard__angle"><p class="mono-label">An angle that works · Example</p><p><?php echo esc_html( $gb_v['angle'] ); ?></p></div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec sec--wash" id="markets" aria-labelledby="mk-h">
	<div class="wrap">
		<?php echo gb_sec_head( 'Markets', 'Four markets, *worked on their clock.*', 'Your buyers are in the US, UK, UAE and Australia. We time every send and call to their business hours.', array( 'id' => 'mk-h' ) ); ?>
		<?php echo gb_v15_clocks(); ?>
		<div class="points points--mk">
			<div class="point"><h3 class="h4">Local timing.</h3><p>Emails land and calls ring during your buyer’s working day.</p></div>
			<div class="point"><h3 class="h4">Local language.</h3><p>US or UK spelling and tone, matched to the buyer.</p></div>
			<div class="point"><h3 class="h4">Local proof.</h3><p>We lead with the clients and examples that matter in that market.</p></div>
		</div>
	</div>
</section>

<section class="sec sec--tight" aria-labelledby="nl-h">
	<div class="wrap">
		<div class="card notlisted">
			<h2 class="h3" id="nl-h">Selling a different B2B service?</h2>
			<p>If you sell expertise to decision-makers, the system works the same way. Tell us who you sell to.</p>
			<?php echo gb_btn( 'Send a message', gb_url( 'contact', 'message' ), 'secondary', 'md' ); ?>
		</div>
	</div>
</section>

<?php
echo gb_cta_band(
	'Bring your three best clients. *We’ll find more like them.*',
	'A 30-minute call on your buyers, your markets and the channel mix to start with.',
	array( 'Book a call', gb_url( 'contact', 'book' ) ),
	array( 'See how it works', gb_url( 'services' ) )
);
get_footer();
