<?php
/**
 * Section: Hero / First View
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$hero_img    = esc_url( luckup_get( 'luckup_hero_image', LUCKUP_URI . '/assets/img/hero.jpg' ) );
$hero_img_sp = esc_url( luckup_get( 'luckup_hero_image_sp', LUCKUP_URI . '/assets/img/hero-sp.jpg' ) );
$catch       = luckup_get( 'luckup_hero_catch', "初心者女性でも安心\n3ヶ月で変わるパーソナルジム" );
$sub        = luckup_get( 'luckup_hero_sub', '運動が苦手でも大丈夫。"鍛える×整える"で無理なく理想の身体へ' );
$offer      = luckup_get( 'luckup_offer_text', '🎁 今だけ 入会金無料 ＋ 整体1回プレゼント' );
$line_url   = esc_url( luckup_get( 'luckup_line_url', 'https://line.me/R/ti/p/@624qxjzs?oat_content=urlluckup_get( 'luckup_line_url', '#' )ts=11141516' ) );
$cta_text   = esc_html( luckup_get( 'luckup_cta_text', 'LINEで無料相談する' ) );
?>

<section class="hero" id="hero" aria-label="ファーストビュー">
	<!-- Background Image: PC / SP -->
	<div class="hero__bg hero__bg--pc" role="img" aria-label="パーソナルトレーニング風景"
		 style="background-image:url('<?php echo $hero_img; ?>')"></div>
	<div class="hero__bg hero__bg--sp" role="img" aria-label="パーソナルトレーニング風景"
		 style="background-image:url('<?php echo $hero_img_sp; ?>')"></div>
	<div class="hero__overlay"></div>

	<div class="hero__content container">
		<!-- Main Copy -->
		<h1 class="hero__catch fade-up" style="--delay:.1s">
			<?php echo nl2br( esc_html( $catch ) ); ?>
		</h1>
		<p class="hero__sub fade-up" style="--delay:.2s">
			<?php echo nl2br( esc_html( $sub ) ); ?>
		</p>

		<!-- Offer Badge -->
		<div class="hero__offer fade-up" style="--delay:.3s">
			<span class="offer-badge">
				<?php echo wp_kses_post( $offer ); ?>
			</span>
		</div>

		<!-- CTA -->
		<div class="hero__cta fade-up" style="--delay:.4s">
			<a href="<?php echo $line_url; ?>" class="btn btn--line btn--lg" target="_blank" rel="noopener noreferrer">
				<svg class="icon-line" viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.104-.51-.281l-2.443-3.283v2.937c0 .349-.282.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.27.173-.51.43-.596.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.346 0 .631.285.631.63v4.771zm-5.741 0c0 .349-.285.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.63H4.917c-.345 0-.63-.281-.63-.63V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
				<?php echo $cta_text; ?>
			</a>
			<p class="hero__cta-note">＼ 無料体験・カウンセリング受付中 ／</p>
		</div>
	</div>

	<!-- Scroll indicator -->
	<div class="hero__scroll" aria-hidden="true">
		<span>scroll</span>
		<div class="hero__scroll-line"></div>
	</div>
</section>
