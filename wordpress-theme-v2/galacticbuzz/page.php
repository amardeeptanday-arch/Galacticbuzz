<?php
/**
 * Any other page: Privacy policy, Terms and pages added in WordPress.
 * Layout: DESIGN.md §8.9.
 */
get_header();
while ( have_posts() ) :
	the_post();
	?>
<section class="hero hero--page dotted" aria-labelledby="hero-h">
	<div class="wrap wrap-narrow">
		<h1 id="hero-h"><?php the_title(); ?></h1>
	</div>
</section>
<section class="sec sec--page">
	<div class="wrap wrap-narrow prose">
		<?php the_content(); ?>
	</div>
</section>
	<?php
endwhile;
get_footer();
