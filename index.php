<?php
/** Fallback template for posts and pages. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main-content" class="xm-page-content">
	<div class="xm-wrap">
		<div class="xm-page-card">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
						<?php if ( is_singular() ) : ?>
							<h1><?php the_title(); ?></h1>
							<div class="entry-content"><?php the_content(); ?></div>
						<?php else : ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="entry-summary"><?php the_excerpt(); ?></div>
					<?php endif; ?>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<h1><?php esc_html_e( 'Nothing found', 'xpranzo-market' ); ?></h1>
				<p><?php esc_html_e( 'There is no content to display yet.', 'xpranzo-market' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php get_footer(); ?>
