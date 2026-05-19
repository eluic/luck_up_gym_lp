<?php
/**
 * Section: Strengths — 4つの強み
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$line_url   = esc_url( luckup_get( 'luckup_line_url', '#' ) );
$cta_text   = esc_html( luckup_get( 'luckup_cta_text', 'LINEで無料相談する' ) );
$offer      = luckup_get( 'luckup_offer_text', '🎁 今だけ 入会金無料 ＋ 整体1回プレゼント' );

$icons = array(
	1 => '<svg viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2"><circle cx="24" cy="14" r="8"/><path d="M10 40c0-7.732 6.268-14 14-14s14 6.268 14 14"/><circle cx="38" cy="14" r="5" opacity=".5"/></svg>',
	2 => '<svg viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2"><path d="M24 4l4 8h8l-6 6 2 8-8-4-8 4 2-8-6-6h8z"/><path d="M8 34c4-4 8-2 12-2s8-2 12 2" stroke-dasharray="3 3"/><path d="M16 42h16" stroke-linecap="round"/></svg>',
	3 => '<svg viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2"><path d="M24 44c11.046 0 20-8.954 20-20S35.046 4 24 4 4 12.954 4 24s8.954 20 20 20z"/><path d="M16 24l6 6 10-12"/></svg>',
	4 => '<svg viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="8" width="36" height="32" rx="4"/><path d="M6 16h36"/><circle cx="24" cy="30" r="6"/><path d="M21 30l2 2 4-4"/></svg>',
);

$defaults = array(
	1 => array(
		'title' => '初心者・女性が8割',
		'desc'  => '会員の8割が運動初心者・女性です。一人ひとりのペースに合わせた指導で、無理なくスタートできます。',
	),
	2 => array(
		'title' => '整体 × トレーニング',
		'desc'  => '「鍛える」だけでなく「整える」。トレーニングと整体を組み合わせた独自メソッドで、体の不調も改善。',
	),
	3 => array(
		'title' => '無理な食事制限なし',
		'desc'  => '極端な食事制限は行いません。生活に寄り添ったアドバイスで、リバウンドしにくい食習慣を身につけます。',
	),
	4 => array(
		'title' => '通いやすい料金設定',
		'desc'  => '1回あたり¥4,250〜。パーソナルジムなのにリーズナブル。ペアトレーニングならさらにお得。',
	),
);
?>

<section class="strengths" id="strengths" aria-label="LUCK UP GYMの強み">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Why Choose Us</p>
			<h2 class="section-header__title">選ばれる<span class="text-gold">4つ</span>の理由</h2>
		</div>

		<div class="strengths__grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) :
				$title = esc_html( luckup_get( "luckup_strength_{$i}_title", $defaults[ $i ]['title'] ) );
				$desc  = esc_html( luckup_get( "luckup_strength_{$i}_desc", $defaults[ $i ]['desc'] ) );
			?>
			<article class="strength-card fade-up" style="--delay:<?php echo ( $i - 1 ) * 0.1; ?>s">
				<div class="strength-card__icon" aria-hidden="true">
					<?php echo $icons[ $i ]; ?>
				</div>
				<span class="strength-card__num"><?php echo str_pad( $i, 2, '0', STR_PAD_LEFT ); ?></span>
				<h3 class="strength-card__title"><?php echo $title; ?></h3>
				<p class="strength-card__desc"><?php echo $desc; ?></p>
			</article>
			<?php endfor; ?>
		</div>

		<!-- CTA after strengths -->
		<div class="section-cta fade-up">
			<p class="offer-badge offer-badge--lg"><?php echo wp_kses_post( $offer ); ?></p>
			<a href="<?php echo $line_url; ?>" class="btn btn--line btn--lg" target="_blank" rel="noopener noreferrer">
				<svg class="icon-line" viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.104-.51-.281l-2.443-3.283v2.937c0 .349-.282.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.27.173-.51.43-.596.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.346 0 .631.285.631.63v4.771zm-5.741 0c0 .349-.285.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.63H4.917c-.345 0-.63-.281-.63-.63V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
				<?php echo $cta_text; ?>
			</a>
		</div>
	</div>
</section>
