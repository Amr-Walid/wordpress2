<?php
/**
 * Fallback / blog index template.
 *
 * @package Greenio
 */

get_header();
?>
<div class="page-hero">
	<div class="container">
		<h1><?php echo is_search() ? esc_html__( 'Search Results', 'greenio' ) : esc_html( get_the_archive_title() ? wp_strip_all_tags( get_the_archive_title() ) : get_bloginfo( 'name' ) ); ?></h1>
	</div>
</div>

<section class="page-content">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="entry-content">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'blog-post' ); ?> style="margin-bottom:40px;padding-bottom:24px;border-bottom:1px solid var(--line);">
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="meta" style="color:var(--muted);font-size:.85rem;margin-bottom:10px;"><?php echo esc_html( get_the_date() ); ?></div>
						<?php the_excerpt(); ?>
						<a class="btn btn-outline" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'greenio' ); ?></a>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p class="text-center"><?php esc_html_e( 'Nothing found.', 'greenio' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
