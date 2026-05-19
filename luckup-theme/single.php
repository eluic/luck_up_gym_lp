<?php
/**
 * Single Post Template — 投稿詳細
 *
 * @package LuckUp
 */

get_header();
?>

<main class="page-content" id="main-content" role="main">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1 class="page-content__title"><?php the_title(); ?></h1>
				<div class="page-content__body">
					<?php if ( has_post_thumbnail() ) : ?>
						<figure style="margin-bottom:2rem">
							<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
						</figure>
					<?php endif; ?>
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer();
