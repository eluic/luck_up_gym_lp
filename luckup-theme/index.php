<?php
/**
 * Index — fallback template
 *
 * @package LuckUp
 */

get_header();
?>

<main class="page-content" id="main-content" role="main">
	<div class="container">
		<h1 class="page-content__title"><?php bloginfo( 'name' ); ?></h1>
		<div class="page-content__body">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>

			<?php the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '&laquo; 前へ',
				'next_text' => '次へ &raquo;',
			) ); ?>

			<?php else : ?>
				<p>記事が見つかりませんでした。</p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php get_footer();
