<?php
/**
 * Section: Concerns — お悩みパート
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$concerns = array();
for ( $i = 1; $i <= 5; $i++ ) {
	$defaults = array(
		1 => '運動が続かない…',
		2 => '何をすればいいかわからない',
		3 => '食事制限が不安…',
		4 => '年齢とともに体型が崩れてきた',
		5 => '肩こり・腰痛がつらい',
	);
	$text = luckup_get( "luckup_concern_{$i}", $defaults[ $i ] );
	if ( $text ) {
		$concerns[] = $text;
	}
}
?>

<section class="concerns" id="concerns" aria-label="こんなお悩みありませんか？">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Your Concerns</p>
			<h2 class="section-header__title">こんなお悩み<br class="sp-only">ありませんか？</h2>
		</div>

		<ul class="concerns__list" role="list">
			<?php foreach ( $concerns as $index => $concern ) : ?>
			<li class="concerns__item fade-up" style="--delay:<?php echo $index * 0.08; ?>s">
				<span class="concerns__icon" aria-hidden="true">😔</span>
				<span class="concerns__text"><?php echo esc_html( $concern ); ?></span>
			</li>
			<?php endforeach; ?>
		</ul>

		<p class="concerns__closing fade-up">
			<strong>1つでも当てはまる方は、ぜひご覧ください</strong>
		</p>
	</div>
</section>
