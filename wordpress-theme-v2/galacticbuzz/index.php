<?php
/**
 * Fallback template (blog posts, archives, search). The site has no blog,
 * but this keeps any post WordPress shows readable.
 */
get_header();
?>
<section class="hero hero--page dotted" aria-labelledby="hero-h">
	<div class="wrap wrap-narrow">
		<h1 id="hero-h"><?php echo esc_html( is_singular() ? get_the_title() : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	</div>
</section>
<section class="sec sec--page">
	<div class="wrap wrap-narrow prose">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				if ( is_singular() ) {
					the_content();
				} else {
					echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
					the_excerpt();
				}
			endwhile;
		else :
			echo '<p>Nothing here yet.</p>';
		endif;
		?>
	</div>
</section>
<?php
get_footer();
