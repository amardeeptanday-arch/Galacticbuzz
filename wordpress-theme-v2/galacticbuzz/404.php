<?php
/**
 * 404. Layout: DESIGN.md §4.18 and §8.8. Copy: CONTENT.md §8.
 * phpcs:disable WordPress.Security.EscapeOutput -- helpers return escaped HTML.
 */
get_header();
?>
<section class="hero dotted nf" aria-labelledby="hero-h">
	<div class="wrap nf__in">
		<img class="nf__logo" src="<?php echo esc_url( gb_logo_url( 192 ) ); ?>" width="96" height="96" alt="">
		<?php echo gb_eyebrow( '404' ); ?>
		<h1 id="hero-h"><?php echo gb_h( 'The lights are off *on this page.*' ); ?></h1>
		<p class="lead">The link may be old or mistyped. Here’s the way back.</p>
		<div class="btn-row btn-row--center">
			<?php echo gb_btn( 'Go to the homepage', gb_url( '' ), 'primary', 'lg' ); ?>
			<?php echo gb_btn( 'Get started', gb_url( 'contact' ), 'secondary', 'lg', '' ); ?>
		</div>
		<nav class="nf__links" aria-label="Popular pages">
			<a href="<?php echo gb_url( 'services' ); ?>">Services</a>
			<a href="<?php echo gb_url( 'who-we-serve' ); ?>">Who we serve</a>
			<a href="<?php echo gb_url( 'about' ); ?>">Team</a>
			<a href="<?php echo gb_url( 'join' ); ?>">Work with us</a>
		</nav>
	</div>
</section>
<?php
get_footer();
