<?php
/**
 * Page Template — 固定ページ
 *
 * @package LuckUp
 */

get_header();
?>

<main class="page-content" id="main-content" role="main">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<h1 class="page-content__title"><?php the_title(); ?></h1>
			<div class="page-content__body">
				<?php the_content(); ?>
			</div>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer();
