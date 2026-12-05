<?php
/**
 * Site header: the floating pill nav (DESIGN.md §4.1).
 * Menu items: edit the $gb_nav array below.
 */
$gb_nav = array(
	'services'     => 'Services',
	'who-we-serve' => 'Who we serve',
	'about'        => 'Team',
	'join'         => 'Work with us',
);
$gb_cur = gb_current();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#FFFDF6">
<script>document.documentElement.classList.add('js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<?php get_template_part( 'template-parts/sprite' ); ?>
<header class="site-nav" id="siteNav">
	<div class="nav-pill">
		<a class="nav-logo" href="<?php echo gb_url( '' ); ?>" aria-label="Galactic Buzz home">
			<img src="<?php echo esc_url( gb_logo_url( 192 ) ); ?>" width="36" height="36" alt="">
			<span class="wordmark" aria-hidden="true">Galactic Buzz</span>
		</a>
		<nav class="nav-links" aria-label="Main">
			<?php foreach ( $gb_nav as $gb_slug => $gb_label ) : ?>
			<a href="<?php echo gb_url( $gb_slug ); ?>"<?php echo $gb_cur === $gb_slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $gb_label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="nav-right">
			<a class="nav-cta" href="<?php echo gb_url( 'contact', 'book' ); ?>">Book a call</a>
			<button class="menu-btn" type="button" id="menuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="mnav">
				<?php echo gb_icon( 'menu', 22, 'menu-btn__open' ); // phpcs:ignore -- escaped in gb_icon. ?>
				<?php echo gb_icon( 'close', 22, 'menu-btn__close' ); // phpcs:ignore ?>
			</button>
		</div>
	</div>
	<nav class="mnav" id="mnav" aria-label="Mobile" hidden>
		<ul>
			<?php
			$gb_mnav = array(
				''             => array( 'Home', 'home' ),
				'services'     => array( 'Services', 'services' ),
				'who-we-serve' => array( 'Who we serve', 'who-we-serve' ),
				'about'        => array( 'Team', 'about' ),
				'join'         => array( 'Work with us', 'join' ),
				'contact'      => array( 'Get started', 'contact' ),
			);
			foreach ( $gb_mnav as $gb_slug => $gb_item ) :
				$gb_on = $gb_cur === $gb_item[1];
				?>
			<li><a href="<?php echo gb_url( $gb_slug ); ?>"<?php echo $gb_on ? ' aria-current="page"' : ''; ?>><span><?php echo esc_html( $gb_item[0] ); ?></span><?php echo gb_icon( 'arrow', 20 ); // phpcs:ignore ?></a></li>
			<?php endforeach; ?>
		</ul>
		<a class="btn btn--primary btn--lg btn--block" href="<?php echo gb_url( 'contact', 'book' ); ?>">Book a call <?php echo gb_icon( 'arrow', 16, 'btn__ic' ); // phpcs:ignore ?></a>
		<?php $gb_mail = gb_mod( 'contact_email' ); if ( $gb_mail ) : ?>
		<a class="mnav__mail" href="mailto:<?php echo esc_attr( antispambot( $gb_mail ) ); ?>"><?php echo esc_html( antispambot( $gb_mail ) ); ?></a>
		<?php endif; ?>
	</nav>
</header>

<main id="main" tabindex="-1">
