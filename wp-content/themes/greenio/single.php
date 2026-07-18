<?php
/**
 * Single post template (blog).
 *
 * @package Greenio
 */

get_header();

while ( have_posts() ) : the_post(); ?>
	<div class="page-hero">
		<div class="container"><h1><?php the_title(); ?></h1></div>
	</div>
	<section class="page-content">
		<div class="container">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
<?php endwhile;

get_footer();
