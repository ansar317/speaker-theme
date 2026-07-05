<?php
/**
 * Fallback template (required by WordPress for every theme).
 * The directory itself lives in front-page.php.
 */
get_header();
?>
<main class="sd-page">
	<div class="sd-container">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article>
					<h1><?php the_title(); ?></h1>
					<div><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p>Nothing found.</p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
