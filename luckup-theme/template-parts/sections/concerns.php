<?php
/**
 * Section: Concerns — お悩みパート
 *
 * Layout: Title → Photo → Checklist
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$concerns_defaults = array(
	1 => '運動が続かない',
	2 => 'ジムに行っても何をしたらいいかわからない',
	3 => '食事制限がキツそうで不安',
	4 => '年齢とともに体型が崩れてきた',
	5 => '肩こり・腰痛も気になる',
);

$concerns = array();
for ( $i = 1; $i <= 5; $i++ ) {
	$text = luckup_get( "luckup_concern_{$i}", $concerns_defaults[ $i ] );
	if ( $text ) {
		$concerns[] = $text;
	}
}

$concerns_img = esc_url( luckup_get( 'luckup_concerns_image', LUCKUP_URI . '/assets/img/concerns.jpg' ) );
?>

<section class="concerns" id="concerns" aria-label="こんなお悩みありませんか？">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Your Concerns</p>
			<h2 class="section-header__title">こんなお悩み<br class="sp-only">ありませんか？</h2>
		</div>

		<!-- Photo -->
		<div class="concerns__photo fade-up">
			<img src="<?php echo $concerns_img; ?>" alt="お悩みイメージ" width="800" height="534" loading="lazy">
		</div>

		<!-- Checklist -->
		<ul class="concerns__list" role="list">
			<?php foreach ( $concerns as $index => $text ) : ?>
			<li class="concerns__item fade-up" style="--delay:<?php echo $index * 0.08; ?>s">
				<span class="concerns__check" aria-hidden="true">
					<svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M6 10l3 3 5-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</span>
				<span class="concerns__text"><?php echo esc_html( $text ); ?></span>
			</li>
			<?php endforeach; ?>
		</ul>

		<p class="concerns__closing fade-up">
			<strong>1つでも当てはまる方は、ぜひご覧ください</strong>
		</p>
	</div>
</section>
