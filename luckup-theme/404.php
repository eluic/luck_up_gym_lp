<?php
/**
 * 404 Template — ページが見つかりません
 *
 * @package LuckUp
 */

get_header();
?>

<main class="error-404" id="main-content" role="main">
	<div class="container">
		<p class="error-404__code" aria-hidden="true">404</p>
		<h1 class="error-404__title">ページが見つかりませんでした</h1>
		<p class="error-404__text">
			お探しのページは移動または削除された可能性があります。
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="error-404__link">
			トップページへ戻る
		</a>
	</div>
</main>

<?php get_footer();
