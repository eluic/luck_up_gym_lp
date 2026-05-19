<?php
/**
 * Front Page Template — LP型トップページ
 *
 * @package LuckUp
 */

get_header();
?>

<main id="main-content" role="main">

	<?php // 1. ファーストビュー ?>
	<?php get_template_part( 'template-parts/sections/hero' ); ?>

	<?php // 2. 共感パート「こんなお悩みありませんか？」 ?>
	<?php get_template_part( 'template-parts/sections/concerns' ); ?>

	<?php // 3. 解決策「鍛える × 整える」 ?>
	<?php get_template_part( 'template-parts/sections/solution' ); ?>

	<?php // 4. 強み（カード4枚 + CTA） ?>
	<?php get_template_part( 'template-parts/sections/strengths' ); ?>

	<?php // 5. Before / After ?>
	<?php get_template_part( 'template-parts/sections/before-after' ); ?>

	<?php // 6. 料金表 ?>
	<?php get_template_part( 'template-parts/sections/pricing' ); ?>

	<?php // 7. 入会の流れ ?>
	<?php get_template_part( 'template-parts/sections/flow' ); ?>

	<?php // 8. FAQ ?>
	<?php get_template_part( 'template-parts/sections/faq' ); ?>

	<?php // 9. トレーナー紹介 ?>
	<?php get_template_part( 'template-parts/sections/trainer' ); ?>

	<?php // 10. クロージング ?>
	<?php get_template_part( 'template-parts/sections/closing' ); ?>

	<?php // 11. アクセス ?>
	<?php get_template_part( 'template-parts/sections/access' ); ?>

</main>

<?php
get_footer();
