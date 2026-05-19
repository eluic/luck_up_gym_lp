<?php
/**
 * Section: Before / After
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$has_items = false;
$items     = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$label = luckup_get( "luckup_ba_{$i}_label" );
	if ( $label ) {
		$has_items = true;
		$items[]   = array(
			'label'   => $label,
			'result'  => luckup_get( "luckup_ba_{$i}_result" ),
			'period'  => luckup_get( "luckup_ba_{$i}_period" ),
			'before'  => luckup_get( "luckup_ba_{$i}_before" ),
			'after'   => luckup_get( "luckup_ba_{$i}_after" ),
			'comment' => luckup_get( "luckup_ba_{$i}_comment" ),
		);
	}
}

// Show placeholder data when customizer data is empty
if ( ! $has_items ) {
	$items = array(
		array(
			'label'  => '30代女性',
			'result' => '−5kg / 姿勢改善',
			'period' => '3ヶ月',
			'before' => '',
			'after'  => '',
			'comment' => '運動が苦手でしたが、先生の丁寧な指導のおかげで楽しく続けられました。整体で肩こりもラクになり、毎日が快適です！',
		),
		array(
			'label'  => '40代女性',
			'result' => '−8kg / ウエスト−10cm',
			'period' => '6ヶ月',
			'before' => '',
			'after'  => '',
			'comment' => '年齢的にもう無理かなと思っていましたが、食事制限なしでここまで変われるとは驚きです。自信がつきました！',
		),
		array(
			'label'  => '50代女性',
			'result' => '腰痛改善 / 体力UP',
			'period' => '4ヶ月',
			'before' => '',
			'after'  => '',
			'comment' => '腰痛がひどくて整体目的で通い始めましたが、トレーニングも無理なくでき、今では体が軽くなりました。',
		),
	);
}
?>

<section class="before-after" id="before-after" aria-label="お客様の変化">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Results</p>
			<h2 class="section-header__title">お客様の<span class="text-gold">変化</span></h2>
			<p class="section-header__note">※効果には個人差があります</p>
		</div>

		<div class="ba__grid">
			<?php foreach ( $items as $index => $item ) : ?>
			<article class="ba-card fade-up" style="--delay:<?php echo $index * 0.1; ?>s">
				<div class="ba-card__header">
					<span class="ba-card__label"><?php echo esc_html( $item['label'] ); ?></span>
					<?php if ( $item['period'] ) : ?>
					<span class="ba-card__period"><?php echo esc_html( $item['period'] ); ?></span>
					<?php endif; ?>
				</div>

				<?php if ( $item['before'] && $item['after'] ) : ?>
				<div class="ba-card__images">
					<div class="ba-card__img">
						<span class="ba-card__tag">Before</span>
						<img src="<?php echo esc_url( $item['before'] ); ?>"
							 alt="<?php echo esc_attr( $item['label'] ); ?> Before" loading="lazy" width="240" height="300">
					</div>
					<div class="ba-card__arrow" aria-hidden="true">→</div>
					<div class="ba-card__img">
						<span class="ba-card__tag ba-card__tag--after">After</span>
						<img src="<?php echo esc_url( $item['after'] ); ?>"
							 alt="<?php echo esc_attr( $item['label'] ); ?> After" loading="lazy" width="240" height="300">
					</div>
				</div>
				<?php endif; ?>

				<div class="ba-card__result">
					<span class="ba-card__result-text"><?php echo esc_html( $item['result'] ); ?></span>
				</div>

				<?php if ( $item['comment'] ) : ?>
				<blockquote class="ba-card__comment">
					<p><?php echo esc_html( $item['comment'] ); ?></p>
				</blockquote>
				<?php endif; ?>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
